<x-storefront-layout title="Order confirmed | {{ config('app.name') }}" robots="noindex, nofollow">
    <div class="mx-auto max-w-2xl px-4 py-12">
        @if ($order->payment_status === 'unpaid')
            <h1 class="text-2xl font-bold mb-2">Order received — confirming your payment</h1>
            <p class="text-gray-600 mb-8">Order <strong>{{ $order->order_number }}</strong>. We're waiting for the payment confirmation from the gateway; you'll get an email as soon as it's confirmed. If this takes more than a few minutes, contact us with your order number.</p>
        @elseif ($order->payment_status === 'paid')
            <h1 class="text-2xl font-bold mb-2">Payment received — thank you</h1>
            <p class="text-gray-600 mb-8">Order <strong>{{ $order->order_number }}</strong>. A confirmation email is on its way.</p>
        @else
            <h1 class="text-2xl font-bold mb-2">Thank you — your order is confirmed</h1>
            <p class="text-gray-600 mb-8">Order <strong>{{ $order->order_number }}</strong>. A confirmation email is on its way.</p>
        @endif

        <div class="border border-gray-200 rounded divide-y divide-gray-100 mb-6">
            @foreach ($order->items as $item)
                <div class="p-4 flex justify-between text-sm">
                    <span>{{ $item->product_name }} ({{ $item->sku }}) &times; {{ $item->quantity }}</span>
                    <span>{{ $order->currency }} {{ number_format((float) $item->line_total, 2) }}</span>
                </div>
            @endforeach
        </div>

        <dl class="text-sm space-y-2 max-w-xs ml-auto mb-8">
            <div class="flex justify-between">
                <dt class="text-gray-500">Subtotal</dt>
                <dd>{{ number_format((float) $order->subtotal, 2) }}</dd>
            </div>
            @if ($order->discount > 0)
                <div class="flex justify-between text-green-700">
                    <dt>Discount</dt>
                    <dd>-{{ number_format((float) $order->discount, 2) }}</dd>
                </div>
            @endif
            <div class="flex justify-between">
                <dt class="text-gray-500">Shipping</dt>
                <dd>{{ $order->shipping_cost > 0 ? number_format((float) $order->shipping_cost, 2) : 'Free' }}</dd>
            </div>
            <div class="flex justify-between font-semibold text-base pt-2 border-t border-gray-200">
                <dt>Total</dt>
                <dd>{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</dd>
            </div>
        </dl>

        <p class="text-sm text-gray-500 mb-1">Payment method: {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method) }}</p>
        <p class="text-sm text-gray-500">Shipping to: {{ $order->shipping_address['line1'] }}, {{ $order->shipping_address['city'] }}, {{ ucwords($order->shipping_address['province']) }}</p>

        <a href="{{ route('shop') }}" class="inline-block mt-8 text-sm text-blue-600 hover:underline">Continue shopping</a>
    </div>
</x-storefront-layout>
