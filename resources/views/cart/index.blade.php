@php
    $subtotal = $cart->subtotal();
    $discount = $cart->discount();
    $total = $subtotal - $discount + $shippingEstimate;
@endphp

<x-storefront-layout title="Cart | {{ config('app.name') }}" robots="noindex, follow">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Your Cart</h1>

        @if (session('status'))
            <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 px-4 py-2 text-sm">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 px-4 py-2 text-sm">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($cart->items->isEmpty())
            <p class="text-gray-500">Your cart is empty. <a href="{{ route('shop') }}" class="text-blue-600 hover:underline">Browse the catalog</a>.</p>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 border border-gray-200 rounded divide-y divide-gray-100">
                    @foreach ($cart->items as $item)
                        <div class="p-4 flex items-center gap-4">
                            @if ($item->product->primaryImage)
                                <img src="{{ asset('storage/'.$item->product->primaryImage->path) }}" alt="{{ $item->product->primaryImage->alt_text }}" class="w-16 h-16 object-cover rounded border border-gray-200">
                            @else
                                <div class="w-16 h-16 bg-gray-100 rounded"></div>
                            @endif

                            <div class="flex-1">
                                <a href="{{ route('product.show', $item->product) }}" class="font-medium hover:underline">{{ $item->product->name }}</a>
                                <p class="text-sm text-gray-500">{{ $item->product->currency }} {{ number_format((float) $item->product->currentPrice(), 2) }} @if ($item->product->unit) &middot; {{ $item->product->unit }} @endif</p>

                                @if ($item->product->is_restricted)
                                    <p class="text-xs text-amber-700 mt-1">Restricted item.</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $item->id }}" class="sr-only">Quantity</label>
                                <input type="number" name="quantity" id="qty-{{ $item->id }}" min="1" max="999" value="{{ $item->quantity }}" class="w-16 border-gray-300 rounded shadow-sm text-sm">
                                <button type="submit" class="text-sm text-blue-600 hover:underline">Update</button>
                            </form>

                            <p class="w-28 text-right font-medium">{{ $item->product->currency }} {{ number_format($item->lineTotal(), 2) }}</p>

                            <form method="POST" action="{{ route('cart.items.destroy', $item) }}" onsubmit="return confirm('Remove this item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">Remove</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="border border-gray-200 rounded p-4 h-fit">
                    <h2 class="font-semibold mb-3">Order summary</h2>

                    <form method="POST" action="{{ route('cart.coupon.store') }}" class="flex gap-2 mb-4">
                        @csrf
                        <label for="code" class="sr-only">Coupon code</label>
                        <input type="text" name="code" id="code" placeholder="Coupon code" value="{{ $cart->coupon->code ?? '' }}" class="flex-1 border-gray-300 rounded shadow-sm text-sm">
                        <button type="submit" class="text-sm bg-gray-900 text-white px-3 py-1.5 rounded">Apply</button>
                    </form>
                    @if ($cart->coupon)
                        <form method="POST" action="{{ route('cart.coupon.destroy') }}" class="mb-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Remove coupon "{{ $cart->coupon->code }}"</button>
                        </form>
                    @endif

                    <dl class="text-sm space-y-2">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Subtotal</dt>
                            <dd>{{ $cart->items->first()->product->currency }} {{ number_format($subtotal, 2) }}</dd>
                        </div>
                        @if ($discount > 0)
                            <div class="flex justify-between text-green-700">
                                <dt>Discount</dt>
                                <dd>-{{ number_format($discount, 2) }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Estimated shipping</dt>
                            <dd>{{ $shippingEstimate > 0 ? number_format($shippingEstimate, 2) : 'Free' }}</dd>
                        </div>
                        <div class="flex justify-between font-semibold text-base pt-2 border-t border-gray-200">
                            <dt>Total</dt>
                            <dd>{{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <a href="{{ route('checkout.show') }}" class="mt-4 block text-center bg-gray-900 text-white text-sm px-4 py-2.5 rounded">Proceed to checkout</a>
                </div>
            </div>
        @endif
    </div>
</x-storefront-layout>
