<?php

namespace App\Services;

use App\Mail\OrderConfirmationMail;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\PaymentVerificationResult;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private ShippingService $shippingService)
    {
        //
    }

    public function createFromCart(Cart $cart, array $data): Order
    {
        $this->assertStockStillAvailable($cart);

        $isCod = $data['payment_method'] === 'cod';

        $subtotal = $cart->subtotal();
        $discount = $cart->discount();
        $shippingCost = $this->shippingService->rateForProvince($data['shipping_province']);
        if ($subtotal - $discount >= (float) config('shipping.free_shipping_threshold')) {
            $shippingCost = 0.0;
        }
        $total = $subtotal - $discount + $shippingCost;

        $addressSnapshot = [
            'line1' => $data['shipping_line1'],
            'line2' => $data['shipping_line2'] ?? null,
            'city' => $data['shipping_city'],
            'province' => $data['shipping_province'],
            'postal_code' => $data['shipping_postal_code'] ?? null,
            'country' => 'PK',
            'phone' => $data['phone'],
            'email' => $data['email'],
        ];

        return DB::transaction(function () use ($cart, $data, $isCod, $subtotal, $discount, $shippingCost, $total, $addressSnapshot) {
            $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'user_id' => Auth::id(),
                'status' => $isCod ? 'pending' : 'awaiting_payment',
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => 0,
                'discount' => $discount,
                'total' => $total,
                'currency' => 'PKR',
                'payment_method' => $data['payment_method'],
                'payment_status' => $isCod ? 'cod_pending' : 'unpaid',
                'billing_address' => $addressSnapshot,
                'shipping_address' => $addressSnapshot,
                'customer_note' => $data['customer_note'] ?? null,
                'placed_at' => now(),
                'requires_compliance_review' => false,
            ]);

            foreach ($cart->items as $item) {
                $variation = $item->variation;
                $stockOwner = $variation ?? $item->product;

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_variation_id' => $variation?->id,
                    'product_name' => $item->product->name,
                    'variation_label' => $variation?->label(),
                    'sku' => $variation?->sku ?? $item->product->sku,
                    'unit_price' => $item->unitPrice(),
                    'quantity' => $item->quantity,
                    'line_total' => $item->lineTotal(),
                ]);

                // Online payments reserve stock only once the gateway confirms
                // payment (confirmOnlinePayment) so an abandoned checkout
                // doesn't lock stock away indefinitely.
                if ($isCod && $stockOwner->manage_stock) {
                    $stockOwner->decrement('stock_quantity', $item->quantity);
                }
            }

            $order->payments()->create([
                'gateway' => $data['payment_method'],
                'status' => $isCod ? 'cod_pending' : 'pending',
                'amount' => $total,
            ]);

            if (Auth::check()) {
                Auth::user()->addresses()->create([
                    'type' => 'shipping',
                    ...array_intersect_key($addressSnapshot, array_flip(['line1', 'line2', 'city', 'province', 'postal_code', 'country', 'phone'])),
                ]);
            }

            $cart->items()->delete();
            $cart->update(['coupon_id' => null]);

            if ($isCod) {
                Mail::to($data['email'])->queue(new OrderConfirmationMail($order));
            }

            return $order;
        });
    }

    /**
     * Called only after a gateway webhook's signature has been verified and
     * its amount matched against the order — never from a raw request.
     * Idempotent: a duplicate webhook for an already-paid order is a no-op.
     */
    public function confirmOnlinePayment(Order $order, Payment $payment, PaymentVerificationResult $result): bool
    {
        return DB::transaction(function () use ($order, $payment, $result) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();

            if ($payment->status === 'paid') {
                return false;
            }

            $payment->update([
                'status' => 'paid',
                'gateway_txn_id' => $result->gatewayTxnId ?? $payment->gateway_txn_id,
                'raw_response' => $result->rawPayload,
                'paid_at' => now(),
            ]);

            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);

            foreach ($order->items()->with(['product', 'variation'])->get() as $item) {
                $stockOwner = $item->variation ?? $item->product;

                if ($stockOwner && $stockOwner->manage_stock) {
                    $stockOwner->decrement('stock_quantity', $item->quantity);
                }
            }

            Mail::to($order->billing_address['email'])->queue(new OrderConfirmationMail($order));

            return true;
        });
    }

    private function assertStockStillAvailable(Cart $cart): void
    {
        foreach ($cart->items as $item) {
            $product = $item->product;
            $stockOwner = $item->variation ?? $product;

            if ($stockOwner->manage_stock && ($stockOwner->stock_status !== 'in_stock' || $item->quantity > $stockOwner->stock_quantity)) {
                throw ValidationException::withMessages([
                    'cart' => "\"{$product->name}\" no longer has enough stock ({$stockOwner->stock_quantity} available). Please update your cart.",
                ]);
            }
        }
    }

    private function nextOrderNumber(): string
    {
        $year = now()->year;

        return DB::transaction(function () use ($year) {
            $count = Order::withTrashed()
                ->whereYear('created_at', $year)
                ->lockForUpdate()
                ->count();

            return sprintf('MTC-%d-%05d', $year, $count + 1);
        });
    }
}
