<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }} &middot; {{ config('app.brand') }}</title>
    <meta name="robots" content="noindex, nofollow">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900 p-10 max-w-2xl mx-auto text-sm">
    <div class="flex justify-between items-start mb-8 pb-6 border-b-2 border-gray-900">
        <div class="flex items-center gap-2">
            <x-brand-icon class="h-10 w-auto text-brand-700" />
            <div>
                <p class="font-semibold">{{ config('app.brand') }}</p>
                <p class="text-gray-500">{{ \App\Support\StructuredData::addressLine() }}</p>
                <p class="text-gray-500">{{ config('business.phone.display') }} &middot; {{ config('business.email') }}</p>
            </div>
        </div>
        <div class="text-right">
            <h1 class="text-lg font-semibold">Invoice</h1>
            <p class="text-gray-500">{{ $order->order_number }}</p>
            <p class="text-gray-500">{{ $order->placed_at?->format('d M Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6 mb-8">
        <div>
            <h2 class="font-semibold mb-1">Bill to</h2>
            <p class="text-gray-600 leading-relaxed">
                {{ $order->billing_address['email'] ?? '' }}<br>
                {{ $order->billing_address['phone'] ?? '' }}
            </p>
        </div>
        <div>
            <h2 class="font-semibold mb-1">Ship to</h2>
            <p class="text-gray-600 leading-relaxed">
                {{ $order->shipping_address['line1'] ?? '' }}<br>
                @if (! empty($order->shipping_address['line2']))
                    {{ $order->shipping_address['line2'] }}<br>
                @endif
                {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['province'] ?? '' }}
                {{ $order->shipping_address['postal_code'] ?? '' }}<br>
                {{ $order->shipping_address['country'] ?? '' }}
            </p>
        </div>
    </div>

    <table class="w-full text-left mb-6">
        <thead class="border-b border-gray-300">
            <tr>
                <th class="py-2">Product</th>
                <th class="py-2">SKU</th>
                <th class="py-2">Qty</th>
                <th class="py-2 text-right">Unit price</th>
                <th class="py-2 text-right">Line total</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach ($order->items as $item)
                <tr>
                    <td class="py-2">{{ $item->product_name }}{{ $item->variation_label ? ' — '.$item->variation_label : '' }}</td>
                    <td class="py-2 text-gray-500">{{ $item->sku }}</td>
                    <td class="py-2">{{ $item->quantity }}</td>
                    <td class="py-2 text-right">{{ $order->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="py-2 text-right">{{ $order->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex justify-end mb-8">
        <table class="text-right">
            <tr><td class="pr-4 text-gray-500">Subtotal</td><td>{{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}</td></tr>
            <tr><td class="pr-4 text-gray-500">Discount</td><td>-{{ $order->currency }} {{ number_format((float) $order->discount, 2) }}</td></tr>
            <tr><td class="pr-4 text-gray-500">Shipping</td><td>{{ $order->currency }} {{ number_format((float) $order->shipping_cost, 2) }}</td></tr>
            <tr class="font-semibold"><td class="pr-4">Total</td><td>{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td></tr>
        </table>
    </div>

    <p class="text-gray-500">Payment method: {{ strtoupper($order->payment_method ?? '—') }} &middot; {{ str_replace('_', ' ', $order->payment_status) }}</p>

    <div class="mt-10 print:hidden">
        <button onclick="window.print()" class="btn-primary btn-sm">Print</button>
    </div>
</body>
</html>
