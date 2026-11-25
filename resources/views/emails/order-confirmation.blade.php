<x-mail::message>
# Thank you for your order

Order **{{ $order->order_number }}** has been received.

<x-mail::table>
| Item | Qty | Line total |
| :--- | :-: | ---------: |
@foreach ($order->items as $item)
| {{ $item->product_name }}{{ $item->variation_label ? ' — '.$item->variation_label : '' }} ({{ $item->sku }}) | {{ $item->quantity }} | {{ $order->currency }} {{ number_format((float) $item->line_total, 2) }} |
@endforeach
</x-mail::table>

Subtotal: {{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}
@if ($order->discount > 0)
Discount: -{{ number_format((float) $order->discount, 2) }}
@endif
Shipping: {{ $order->shipping_cost > 0 ? number_format((float) $order->shipping_cost, 2) : 'Free' }}
**Total: {{ $order->currency }} {{ number_format((float) $order->total, 2) }}**

Payment method: {{ $order->payment_method === 'cod' ? 'Cash on Delivery' : $order->payment_method }}

Thanks,<br>
{{ config('app.brand') }}
</x-mail::message>
