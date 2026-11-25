@php
    $subtotal = $cart->subtotal();
    $discount = $cart->discount();
    $total = $subtotal - $discount + $shippingEstimate;
@endphp

<x-storefront-layout title="Cart | {{ config('app.brand') }}" robots="noindex, follow">
    <div class="mx-auto max-w-5xl px-4 py-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mb-6">Your Cart</h1>

        @if (session('status'))
            <div class="mb-4 rounded-xl bg-sage-50 ring-1 ring-sage-200 text-sage-800 px-4 py-2.5 text-sm">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-2.5 text-sm">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($cart->items->isEmpty())
            <div class="card p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a1.125 1.125 0 0 0-1.083-1.362H5.106M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                <p class="mt-4 text-ink-500">Your cart is empty.</p>
                <a href="{{ route('shop') }}" class="mt-5 inline-flex btn-primary">Browse the catalog</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 card divide-y divide-ink-100 overflow-hidden">
                    @foreach ($cart->items as $item)
                        <div class="p-4 flex flex-wrap sm:flex-nowrap items-center gap-4">
                            @if ($item->product->primaryImage)
                                <img src="{{ asset('storage/'.$item->product->primaryImage->path) }}" alt="{{ $item->product->primaryImage->alt_text }}" class="w-16 h-16 object-cover rounded-lg ring-1 ring-ink-100">
                            @else
                                <div class="w-16 h-16 bg-ink-100 rounded-lg"></div>
                            @endif

                            <div class="flex-1 min-w-[10rem]">
                                <a href="{{ route('product.show', $item->product) }}" class="font-semibold text-ink-900 hover:text-brand-700">{{ $item->product->name }}</a>
                                @if ($item->variation)
                                    <p class="text-xs text-ink-500">{{ $item->variation->label() }}</p>
                                @endif
                                <p class="text-sm text-ink-500">{{ $item->product->currency }} {{ number_format($item->unitPrice(), 2) }} @if ($item->product->unit) &middot; {{ $item->product->unit }} @endif</p>

                                @if ($item->product->is_restricted)
                                    <p class="text-xs text-amber-700 mt-1">Restricted item.</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="qty-{{ $item->id }}" class="sr-only">Quantity</label>
                                <input type="number" name="quantity" id="qty-{{ $item->id }}" min="1" max="999" value="{{ $item->quantity }}" class="field-input w-16 text-center text-sm">
                                <button type="submit" class="text-sm font-medium link-brand">Update</button>
                            </form>

                            <p class="w-28 text-right font-semibold text-ink-900">{{ $item->product->currency }} {{ number_format($item->lineTotal(), 2) }}</p>

                            <form method="POST" action="{{ route('cart.items.destroy', $item) }}" onsubmit="return confirm('Remove this item?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Remove</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="card p-5 h-fit">
                    <h2 class="font-semibold text-ink-900 mb-3">Order summary</h2>

                    <form method="POST" action="{{ route('cart.coupon.store') }}" class="flex gap-2 mb-4">
                        @csrf
                        <label for="code" class="sr-only">Coupon code</label>
                        <input type="text" name="code" id="code" placeholder="Coupon code" value="{{ $cart->coupon->code ?? '' }}" class="field-input flex-1 text-sm">
                        <button type="submit" class="btn-secondary btn-sm">Apply</button>
                    </form>
                    @if ($cart->coupon)
                        <form method="POST" action="{{ route('cart.coupon.destroy') }}" class="mb-4">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-red-600 hover:text-red-700">Remove coupon "{{ $cart->coupon->code }}"</button>
                        </form>
                    @endif

                    <dl class="text-sm space-y-2">
                        <div class="flex justify-between">
                            <dt class="text-ink-500">Subtotal</dt>
                            <dd class="text-ink-900">{{ $cart->items->first()->product->currency }} {{ number_format($subtotal, 2) }}</dd>
                        </div>
                        @if ($discount > 0)
                            <div class="flex justify-between text-sage-700">
                                <dt>Discount</dt>
                                <dd>-{{ number_format($discount, 2) }}</dd>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-ink-500">Estimated shipping</dt>
                            <dd class="text-ink-900">{{ $shippingEstimate > 0 ? number_format($shippingEstimate, 2) : 'Free' }}</dd>
                        </div>
                        <div class="flex justify-between font-bold text-base pt-2 border-t border-ink-100 text-ink-900">
                            <dt>Total</dt>
                            <dd>{{ number_format($total, 2) }}</dd>
                        </div>
                    </dl>

                    <a href="{{ route('checkout.show') }}" class="mt-5 btn-primary w-full">Proceed to checkout</a>
                </div>
            </div>
        @endif
    </div>
</x-storefront-layout>
