@php
    $subtotalAfterDiscount = $cart->subtotal() - $cart->discount();
@endphp

<x-storefront-layout title="Checkout | {{ config('app.name') }}" robots="noindex, follow">
    <div
        class="mx-auto max-w-5xl px-4 py-8"
        x-data="{
            province: '',
            rates: {{ Illuminate\Support\Js::from($zoneRates) }},
            defaultRate: {{ $defaultRate }},
            subtotal: {{ $subtotalAfterDiscount }},
            freeThreshold: {{ $freeThreshold }},
            get shipping() {
                if (this.subtotal >= this.freeThreshold) return 0;
                return this.rates[this.province.trim().toLowerCase()] ?? this.defaultRate;
            },
            get total() {
                return this.subtotal + this.shipping;
            },
        }"
    >
        <h1 class="text-2xl font-bold mb-6">Checkout</h1>

        @if ($errors->any())
            <div class="mb-6 rounded bg-red-50 border border-red-200 text-red-800 px-4 py-2 text-sm">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf

            <div class="lg:col-span-2 space-y-8">
                <section>
                    <h2 class="font-semibold mb-3">Contact</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1" for="email">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="phone">Phone</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', auth()->user()?->phone) }}" required class="w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>
                    @guest
                        <p class="text-xs text-gray-500 mt-2">Checking out as a guest. <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Log in</a> if you have an account.</p>
                    @endguest
                </section>

                <section>
                    <h2 class="font-semibold mb-3">Shipping address</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium mb-1" for="shipping_line1">Address line 1</label>
                            <input type="text" name="shipping_line1" id="shipping_line1" value="{{ old('shipping_line1') }}" required class="w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium mb-1" for="shipping_line2">Address line 2 <span class="text-gray-400">(optional)</span></label>
                            <input type="text" name="shipping_line2" id="shipping_line2" value="{{ old('shipping_line2') }}" class="w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="shipping_city">City</label>
                            <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required class="w-full border-gray-300 rounded shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="shipping_province">Province</label>
                            <select name="shipping_province" id="shipping_province" x-model="province" required class="w-full border-gray-300 rounded shadow-sm">
                                <option value="">— Select —</option>
                                @foreach (array_keys($zoneRates) as $province)
                                    <option value="{{ $province }}" @selected(old('shipping_province') === $province)>{{ ucwords($province) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="shipping_postal_code">Postal code <span class="text-gray-400">(optional)</span></label>
                            <input type="text" name="shipping_postal_code" id="shipping_postal_code" value="{{ old('shipping_postal_code') }}" class="w-full border-gray-300 rounded shadow-sm">
                        </div>
                    </div>
                </section>

                <section>
                    <h2 class="font-semibold mb-3">Payment method</h2>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="radio" name="payment_method" value="cod" checked>
                            Cash on Delivery
                        </label>
                        @if (\App\Services\Payments\PaymentSettings::safepayEnabled())
                            <label class="flex items-center gap-2 text-sm">
                                <input type="radio" name="payment_method" value="safepay">
                                Card / JazzCash / EasyPaisa (via Safepay)
                            </label>
                        @else
                            <label class="flex items-center gap-2 text-sm text-gray-400">
                                <input type="radio" disabled>
                                Online payment (card / JazzCash / EasyPaisa) — coming soon
                            </label>
                        @endif
                    </div>
                </section>

                <section>
                    <label class="block text-sm font-medium mb-1" for="customer_note">Order note <span class="text-gray-400">(optional)</span></label>
                    <textarea name="customer_note" id="customer_note" rows="3" class="w-full border-gray-300 rounded shadow-sm">{{ old('customer_note') }}</textarea>
                </section>
            </div>

            <div class="border border-gray-200 rounded p-4 h-fit">
                <h2 class="font-semibold mb-3">Order summary</h2>
                <ul class="text-sm divide-y divide-gray-100 mb-3">
                    @foreach ($cart->items as $item)
                        <li class="py-2 flex justify-between gap-2">
                            <span>{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                            <span>{{ number_format($item->lineTotal(), 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="text-sm space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Subtotal</dt>
                        <dd>{{ number_format($subtotalAfterDiscount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Shipping</dt>
                        <dd><span x-text="shipping.toFixed(2)"></span></dd>
                    </div>
                    <div class="flex justify-between font-semibold text-base pt-2 border-t border-gray-200">
                        <dt>Total</dt>
                        <dd>PKR <span x-text="total.toFixed(2)"></span></dd>
                    </div>
                </dl>
                <button type="submit" class="mt-4 w-full bg-gray-900 text-white text-sm px-4 py-2.5 rounded">Place order</button>
            </div>
        </form>
    </div>
</x-storefront-layout>
