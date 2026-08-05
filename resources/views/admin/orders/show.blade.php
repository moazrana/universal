<x-admin-layout :title="'Order '.$order->order_number">
    <div class="flex justify-between items-start mb-4">
        <div>
            <h2 class="text-lg font-semibold">{{ $order->order_number }}</h2>
            <p class="text-sm text-gray-500">Placed {{ $order->placed_at?->format('d M Y, H:i') }}</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="text-sm text-blue-600 hover:underline self-center">Print invoice</a>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:underline self-center">Back to orders</a>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 space-y-6">
            <div class="bg-white rounded border border-gray-200 overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-2">Product</th>
                            <th class="px-4 py-2">SKU</th>
                            <th class="px-4 py-2">Unit price</th>
                            <th class="px-4 py-2">Qty</th>
                            <th class="px-4 py-2">Line total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-4 py-2">
                                    @if ($item->product)
                                        <a href="{{ route('admin.products.edit', $item->product) }}" class="text-blue-600 hover:underline">{{ $item->product_name }}</a>
                                    @else
                                        {{ $item->product_name }}
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-gray-500">{{ $item->sku }}</td>
                                <td class="px-4 py-2">{{ $order->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="px-4 py-2">{{ $item->quantity }}</td>
                                <td class="px-4 py-2">{{ $order->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="text-sm">
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-right text-gray-500">Subtotal</td>
                            <td class="px-4 py-2">{{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-right text-gray-500">Discount</td>
                            <td class="px-4 py-2">-{{ $order->currency }} {{ number_format((float) $order->discount, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-right text-gray-500">Shipping</td>
                            <td class="px-4 py-2">{{ $order->currency }} {{ number_format((float) $order->shipping_cost, 2) }}</td>
                        </tr>
                        <tr class="font-semibold">
                            <td colspan="4" class="px-4 py-2 text-right">Total</td>
                            <td class="px-4 py-2">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white rounded border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold mb-2">Shipping address</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $order->shipping_address['line1'] ?? '' }}<br>
                        @if (! empty($order->shipping_address['line2']))
                            {{ $order->shipping_address['line2'] }}<br>
                        @endif
                        {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['province'] ?? '' }}
                        {{ $order->shipping_address['postal_code'] ?? '' }}<br>
                        {{ $order->shipping_address['country'] ?? '' }}<br>
                        {{ $order->shipping_address['phone'] ?? '' }}
                    </p>
                </div>
                <div class="bg-white rounded border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold mb-2">Customer</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        {{ $order->billing_address['email'] ?? '—' }}<br>
                        {{ $order->billing_address['phone'] ?? '—' }}<br>
                        @if ($order->user)
                            Account: {{ $order->user->name }}
                        @else
                            Guest checkout
                        @endif
                    </p>
                </div>
            </div>

            @if ($order->customer_note)
                <div class="bg-white rounded border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold mb-2">Customer note</h3>
                    <p class="text-sm text-gray-600">{{ $order->customer_note }}</p>
                </div>
            @endif

            @if ($order->payments->isNotEmpty())
                <div class="bg-white rounded border border-gray-200 p-4">
                    <h3 class="text-sm font-semibold mb-2">Payments</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        @foreach ($order->payments as $payment)
                            <li>{{ strtoupper($payment->gateway) }} &middot; {{ $payment->status }} &middot; {{ $order->currency }} {{ number_format((float) $payment->amount, 2) }}
                                @if ($payment->paid_at)
                                    &middot; paid {{ $payment->paid_at->format('d M Y, H:i') }}
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="bg-white rounded border border-gray-200 p-4 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs text-gray-500 mb-1">Order status</label>
                    <select name="status" class="w-full rounded border-gray-300 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-gray-500 mb-1">Payment status</label>
                    <select name="payment_status" class="w-full rounded border-gray-300 text-sm">
                        @foreach ($paymentStatuses as $status)
                            <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-gray-500 mb-1">Admin note</label>
                    <textarea name="admin_note" rows="4" class="w-full rounded border-gray-300 text-sm">{{ old('admin_note', $order->admin_note) }}</textarea>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white text-sm px-4 py-2 rounded">Save changes</button>
            </form>
        </div>
    </div>
</x-admin-layout>
