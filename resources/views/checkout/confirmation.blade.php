<x-storefront-layout title="Order confirmed | {{ config('app.brand') }}" robots="noindex, nofollow">
    <div class="mx-auto max-w-2xl px-4 py-12">
        <div class="flex h-14 w-14 items-center justify-center rounded-full
            @if ($order->payment_status === 'paid') bg-sage-100 text-sage-700
            @elseif ($order->payment_status === 'unpaid') bg-amber-100 text-amber-700
            @else bg-sage-100 text-sage-700 @endif mb-5">
            @if ($order->payment_status === 'unpaid')
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>
            @else
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
            @endif
        </div>

        @if ($order->payment_status === 'unpaid')
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mb-2">Order received — confirming your payment</h1>
            <p class="text-ink-600 mb-8">Order <strong class="text-ink-900">{{ $order->order_number }}</strong>. We're waiting for the payment confirmation from the gateway; you'll get an email as soon as it's confirmed. If this takes more than a few minutes, contact us with your order number.</p>
        @elseif ($order->payment_status === 'paid')
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mb-2">Payment received — thank you</h1>
            <p class="text-ink-600 mb-8">Order <strong class="text-ink-900">{{ $order->order_number }}</strong>. A confirmation email is on its way.</p>
        @else
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mb-2">Thank you — your order is confirmed</h1>
            <p class="text-ink-600 mb-8">Order <strong class="text-ink-900">{{ $order->order_number }}</strong>. A confirmation email is on its way.</p>
        @endif

        <div class="card divide-y divide-ink-100 mb-6 overflow-hidden">
            @foreach ($order->items as $item)
                <div class="p-4 flex justify-between text-sm">
                    <span class="text-ink-700">{{ $item->product_name }}{{ $item->variation_label ? ' — '.$item->variation_label : '' }} ({{ $item->sku }}) &times; {{ $item->quantity }}</span>
                    <span class="text-ink-900 font-medium">{{ $order->currency }} {{ number_format((float) $item->line_total, 2) }}</span>
                </div>
            @endforeach
        </div>

        <dl class="text-sm space-y-2 max-w-xs ml-auto mb-8">
            <div class="flex justify-between">
                <dt class="text-ink-500">Subtotal</dt>
                <dd class="text-ink-900">{{ number_format((float) $order->subtotal, 2) }}</dd>
            </div>
            @if ($order->discount > 0)
                <div class="flex justify-between text-sage-700">
                    <dt>Discount</dt>
                    <dd>-{{ number_format((float) $order->discount, 2) }}</dd>
                </div>
            @endif
            <div class="flex justify-between">
                <dt class="text-ink-500">Shipping</dt>
                <dd class="text-ink-900">{{ $order->shipping_cost > 0 ? number_format((float) $order->shipping_cost, 2) : 'Free' }}</dd>
            </div>
            <div class="flex justify-between font-bold text-base pt-2 border-t border-ink-100 text-ink-900">
                <dt>Total</dt>
                <dd>{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</dd>
            </div>
        </dl>

        <div class="card p-4 text-sm text-ink-600 space-y-1 mb-8">
            <p>Payment method: <span class="text-ink-900 font-medium">{{ $order->payment_method === 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method) }}</span></p>
            <p>Shipping to: <span class="text-ink-900 font-medium">{{ $order->shipping_address['line1'] }}, {{ $order->shipping_address['city'] }}, {{ ucwords($order->shipping_address['province']) }}</span></p>
        </div>

        <a href="{{ route('shop') }}" class="btn-primary">Continue shopping</a>
    </div>
</x-storefront-layout>
