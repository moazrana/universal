<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function current(): Cart
    {
        $cart = Auth::check()
            ? Cart::firstOrCreate(['user_id' => Auth::id()])
            : Cart::firstOrCreate(['session_id' => session()->getId(), 'user_id' => null]);

        return $cart->load(['items.product.primaryImage', 'items.variation.attributeValues.attribute', 'coupon']);
    }

    /**
     * Item count without creating a cart row for visitors who haven't added anything yet.
     */
    public function itemCount(): int
    {
        $cart = Auth::check()
            ? Cart::where('user_id', Auth::id())->first()
            : Cart::where('session_id', session()->getId())->whereNull('user_id')->first();

        return $cart?->items()->sum('quantity') ?? 0;
    }

    public function add(Product $product, int $quantity, ?ProductVariation $variation = null): CartItem
    {
        $this->assertInStock($product, $quantity, $variation);

        $cart = $this->current();

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variation_id', $variation?->id)
            ->first();
        $newQuantity = $item ? $item->quantity + $quantity : $quantity;

        $this->assertInStock($product, $newQuantity, $variation);

        return $cart->items()->updateOrCreate(
            ['product_id' => $product->id, 'product_variation_id' => $variation?->id],
            ['quantity' => $newQuantity]
        );
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            $item->delete();

            return;
        }

        $this->assertInStock($item->product, $quantity, $item->variation);

        $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    public function applyCoupon(string $code): Coupon
    {
        $cart = $this->current();
        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon || ! $coupon->isValid($cart->subtotal())) {
            throw ValidationException::withMessages(['code' => 'This coupon code is not valid.']);
        }

        $cart->update(['coupon_id' => $coupon->id]);

        return $coupon;
    }

    public function removeCoupon(): void
    {
        $this->current()->update(['coupon_id' => null]);
    }

    public function mergeGuestCartIntoUser(User $user): void
    {
        $guestCart = Cart::where('session_id', session()->getId())->whereNull('user_id')->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $guestItem) {
            $existing = $userCart->items()
                ->where('product_id', $guestItem->product_id)
                ->where('product_variation_id', $guestItem->product_variation_id)
                ->first();

            $userCart->items()->updateOrCreate(
                ['product_id' => $guestItem->product_id, 'product_variation_id' => $guestItem->product_variation_id],
                ['quantity' => ($existing?->quantity ?? 0) + $guestItem->quantity]
            );
        }

        $guestCart->delete();
    }

    private function assertInStock(Product $product, int $quantity, ?ProductVariation $variation = null): void
    {
        $tracked = $variation ?? $product;

        if (! $tracked->manage_stock) {
            return;
        }

        if ($tracked->stock_status !== 'in_stock' || $quantity > $tracked->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$tracked->stock_quantity} of {$product->name} available.",
            ]);
        }
    }
}
