@php
    $subtotalAfterDiscount = $cart->subtotal() - $cart->discount();
@endphp

<x-storefront-layout title="Checkout | {{ config('app.brand') }}" robots="noindex, follow">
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
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mb-6">Checkout</h1>

        @if ($errors->any())
            <div class="mb-6 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-2.5 text-sm">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf

            <div class="lg:col-span-2 space-y-6">
                <section class="card p-5">
                    <h2 class="font-semibold text-ink-900 mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-brand-700 text-xs font-bold">1</span>
                        Contact
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="field-label" for="email">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()?->email) }}" required class="field-input">
                        </div>
                        <div>
                            <label class="field-label" for="phone">Phone</label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone', auth()->user()?->phone) }}" required class="field-input">
                        </div>
                    </div>
                    @guest
                        <p class="field-hint mt-2">Checking out as a guest. <a href="{{ route('login') }}" class="link-brand">Log in</a> if you have an account.</p>
                    @endguest
                </section>

                <section class="card p-5">
                    <h2 class="font-semibold text-ink-900 mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-brand-700 text-xs font-bold">2</span>
                        Shipping address
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="field-label" for="shipping_line1">Address line 1</label>
                            <input type="text" name="shipping_line1" id="shipping_line1" value="{{ old('shipping_line1') }}" required class="field-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="field-label" for="shipping_line2">Address line 2 <span class="text-ink-400">(optional)</span></label>
                            <input type="text" name="shipping_line2" id="shipping_line2" value="{{ old('shipping_line2') }}" class="field-input">
                        </div>
                        <div>
                            <label class="field-label" for="shipping_city">City</label>
                            <input type="text" name="shipping_city" id="shipping_city" value="{{ old('shipping_city') }}" required class="field-input">
                        </div>
                        <div>
                            <label class="field-label" for="shipping_province">Province</label>
                            <select name="shipping_province" id="shipping_province" x-model="province" required class="field-input">
                                <option value="">— Select —</option>
                                @foreach (array_keys($zoneRates) as $province)
                                    <option value="{{ $province }}" @selected(old('shipping_province') === $province)>{{ ucwords($province) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="field-label" for="shipping_postal_code">Postal code <span class="text-ink-400">(optional)</span></label>
                            <input type="text" name="shipping_postal_code" id="shipping_postal_code" value="{{ old('shipping_postal_code') }}" class="field-input">
                        </div>
                    </div>
                </section>

                <section class="card p-5">
                    <h2 class="font-semibold text-ink-900 mb-4 flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-100 text-brand-700 text-xs font-bold">3</span>
                        Payment method
                    </h2>
                    <div class="space-y-2.5">
                        <label class="flex items-center gap-2.5 text-sm rounded-xl ring-1 ring-ink-200 px-4 py-3 has-[:checked]:ring-brand-500 has-[:checked]:bg-brand-50 cursor-pointer">
                            <input type="radio" name="payment_method" value="cod" checked class="text-brand-600 focus:ring-brand-500">
                            Cash on Delivery
                        </label>
                        @if (\App\Services\Payments\PaymentSettings::safepayEnabled())
                            <label class="flex items-center gap-2.5 text-sm rounded-xl ring-1 ring-ink-200 px-4 py-3 has-[:checked]:ring-brand-500 has-[:checked]:bg-brand-50 cursor-pointer">
                                <input type="radio" name="payment_method" value="safepay" class="text-brand-600 focus:ring-brand-500">
                                Card / JazzCash / EasyPaisa (via Safepay)
                            </label>
                        @else
                            <label class="flex items-center gap-2.5 text-sm rounded-xl ring-1 ring-ink-100 px-4 py-3 text-ink-400">
                                <input type="radio" disabled>
                                Online payment (card / JazzCash / EasyPaisa) — coming soon
                            </label>
                        @endif
                    </div>
                </section>

                <section class="card p-5">
                    <label class="field-label" for="customer_note">Order note <span class="text-ink-400">(optional)</span></label>
                    <textarea name="customer_note" id="customer_note" rows="3" class="field-input">{{ old('customer_note') }}</textarea>
                </section>
            </div>

            <div class="card p-5 h-fit">
                <h2 class="font-semibold text-ink-900 mb-3">Order summary</h2>
                <ul class="text-sm divide-y divide-ink-100 mb-3">
                    @foreach ($cart->items as $item)
                        <li class="py-2 flex justify-between gap-2">
                            <span class="text-ink-700">{{ $item->product->name }}{{ $item->variation ? ' ('.$item->variation->label().')' : '' }} &times; {{ $item->quantity }}</span>
                            <span class="text-ink-900">{{ number_format($item->lineTotal(), 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="text-sm space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-ink-500">Subtotal</dt>
                        <dd class="text-ink-900">{{ number_format($subtotalAfterDiscount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-ink-500">Shipping</dt>
                        <dd class="text-ink-900"><span x-text="shipping.toFixed(2)"></span></dd>
                    </div>
                    <div class="flex justify-between font-bold text-base pt-2 border-t border-ink-100 text-ink-900">
                        <dt>Total</dt>
                        <dd>PKR <span x-text="total.toFixed(2)"></span></dd>
                    </div>
                </dl>
                <button type="submit" class="mt-5 btn-primary w-full">Place order</button>
            </div>
        </form>
    </div>
</x-storefront-layout>
