<x-mail::message>
# New order received

Order **{{ $order->order_number }}** was placed {{ $order->placed_at?->timezone('Asia/Karachi')->format('d M Y, g:i A') }}.

**Customer:** {{ $order->billing_address['email'] ?? '' }} · {{ $order->billing_address['phone'] ?? '' }}<br>
**Ship to:** {{ $order->shipping_address['line1'] ?? '' }}{{ ! empty($order->shipping_address['line2']) ? ', '.$order->shipping_address['line2'] : '' }}, {{ $order->shipping_address['city'] ?? '' }}, {{ ucfirst($order->shipping_address['province'] ?? '') }}

<x-mail::table>
| Item | Qty | Line total |
| :--- | :-: | ---------: |
@foreach ($order->items as $item)
| {{ $item->product_name }}{{ $item->variation_label ? ' — '.$item->variation_label : '' }} ({{ $item->sku }}) | {{ $item->quantity }} | {{ $order->currency }} {{ number_format((float) $item->line_total, 2) }} |
@endforeach
</x-mail::table>

**Total: {{ $order->currency }} {{ number_format((float) $order->total, 2) }}**<br>
Payment: {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : ucfirst($order->payment_method).' ('.$order->payment_status.')' }}

@if ($order->customer_note)
**Customer note:** {{ $order->customer_note }}
@endif

<x-mail::button :url="route('admin.orders.show', $order)">
Open order in admin
</x-mail::button>
</x-mail::message>
