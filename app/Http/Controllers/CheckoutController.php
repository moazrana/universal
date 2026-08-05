<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cartService)
    {
        //
    }

    public function show(): View|RedirectResponse
    {
        $cart = $this->cartService->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('checkout.show', [
            'cart' => $cart,
            'zoneRates' => config('shipping.zone_rates'),
            'defaultRate' => config('shipping.default_rate'),
            'freeThreshold' => config('shipping.free_shipping_threshold'),
        ]);
    }

    public function store(CheckoutRequest $request, OrderService $orderService, PaymentGatewayManager $gateways): RedirectResponse
    {
        $cart = $this->cartService->current();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        try {
            $order = $orderService->createFromCart($cart, $request->validated());
        } catch (ValidationException $e) {
            return redirect()->route('cart.index')->withErrors($e->errors());
        }

        session(['order_access_'.$order->id => true]);

        if ($order->payment_method === 'cod') {
            return redirect()->route('checkout.confirmation', $order);
        }

        try {
            $initiation = $gateways->driver($order->payment_method)->initiate($order);
        } catch (\Throwable $e) {
            Log::error('Payment initiation failed', ['order_id' => $order->id, 'error' => $e->getMessage()]);

            $order->update(['status' => 'cancelled']);
            $order->payments()->where('gateway', $order->payment_method)->update(['status' => 'failed']);

            return redirect()->route('checkout.show')
                ->withErrors(['payment_method' => 'We could not start the online payment. Please try again or choose Cash on Delivery.']);
        }

        $order->payments()->where('gateway', $order->payment_method)->update(['gateway_txn_id' => $initiation->gatewayReference]);

        return redirect()->away($initiation->redirectUrl);
    }

    public function confirmation(Order $order): View
    {
        $isOwner = Auth::check() && $order->user_id === Auth::id();
        $hasSessionAccess = session('order_access_'.$order->id) === true;

        abort_unless($isOwner || $hasSessionAccess, 403);

        return view('checkout.confirmation', ['order' => $order->load('items')]);
    }
}
