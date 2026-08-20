<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\ApplyCouponRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariation;
use App\Services\CartService;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cartService)
    {
        //
    }

    public function index(ShippingService $shipping): View
    {
        $cart = $this->cartService->current();

        return view('cart.index', [
            'cart' => $cart,
            'shippingEstimate' => $shipping->estimate($cart),
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $product = Product::findOrFail($request->validated('product_id'));
        $variation = $request->validated('product_variation_id')
            ? ProductVariation::findOrFail($request->validated('product_variation_id'))
            : null;

        try {
            $this->cartService->add($product, (int) $request->validated('quantity'), $variation);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', 'Added to cart.');
    }

    public function update(UpdateCartItemRequest $request, CartItem $item): RedirectResponse
    {
        try {
            $this->cartService->updateQuantity($item, (int) $request->validated('quantity'));
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', 'Cart updated.');
    }

    public function destroy(CartItem $item): RedirectResponse
    {
        abort_unless($item->cart_id === $this->cartService->current()->id, 403);

        $this->cartService->remove($item);

        return back()->with('status', 'Item removed.');
    }

    public function applyCoupon(ApplyCouponRequest $request): RedirectResponse
    {
        try {
            $this->cartService->applyCoupon($request->validated('code'));
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', 'Coupon applied.');
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->cartService->removeCoupon();

        return back()->with('status', 'Coupon removed.');
    }
}
