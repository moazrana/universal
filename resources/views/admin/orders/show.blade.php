<x-admin-layout :title="'Order '.$order->order_number">
    <div class="flex flex-wrap justify-between items-start gap-3 mb-6">
        <div>
            <h2 class="text-lg font-bold text-ink-900">{{ $order->order_number }}</h2>
            <p class="text-sm text-ink-500">Placed {{ $order->placed_at?->format('d M Y, H:i') }}</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="text-sm font-semibold link-brand self-center">Print invoice</a>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-ink-500 hover:text-ink-700 self-center">Back to orders</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="table-wrap">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr>
                            <th class="th-admin">Product</th>
                            <th class="th-admin">SKU</th>
                            <th class="th-admin">Unit price</th>
                            <th class="th-admin">Qty</th>
                            <th class="th-admin">Line total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @foreach ($order->items as $item)
                            <tr class="hover:bg-ink-50">
                                <td class="td-admin">
                                    @if ($item->product)
                                        <a href="{{ route('admin.products.edit', $item->product) }}" class="link-brand font-medium">{{ $item->product_name }}</a>
                                    @else
                                        {{ $item->product_name }}
                                    @endif
                                    @if ($item->variation_label)
                                        <p class="text-xs text-ink-500">{{ $item->variation_label }}</p>
                                    @endif
                                </td>
                                <td class="td-admin text-ink-500 font-mono text-xs">{{ $item->sku }}</td>
                                <td class="td-admin">{{ $order->currency }} {{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="td-admin">{{ $item->quantity }}</td>
                                <td class="td-admin font-medium">{{ $order->currency }} {{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="text-sm">
                        <tr>
                            <td colspan="4" class="td-admin text-right text-ink-500">Subtotal</td>
                            <td class="td-admin">{{ $order->currency }} {{ number_format((float) $order->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="td-admin text-right text-ink-500">Discount</td>
                            <td class="td-admin">-{{ $order->currency }} {{ number_format((float) $order->discount, 2) }}</td>
                        </tr>
                        <tr>
                            <td colspan="4" class="td-admin text-right text-ink-500">Shipping</td>
                            <td class="td-admin">{{ $order->currency }} {{ number_format((float) $order->shipping_cost, 2) }}</td>
                        </tr>
                        <tr class="font-bold text-ink-900">
                            <td colspan="4" class="td-admin text-right">Total</td>
                            <td class="td-admin">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="card p-4">
                    <h3 class="text-sm font-semibold text-ink-900 mb-2">Shipping address</h3>
                    <p class="text-sm text-ink-600 leading-relaxed">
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
                <div class="card p-4">
                    <h3 class="text-sm font-semibold text-ink-900 mb-2">Customer</h3>
                    <p class="text-sm text-ink-600 leading-relaxed">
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
                <div class="card p-4">
                    <h3 class="text-sm font-semibold text-ink-900 mb-2">Customer note</h3>
                    <p class="text-sm text-ink-600">{{ $order->customer_note }}</p>
                </div>
            @endif

            @if ($order->payments->isNotEmpty())
                <div class="card p-4">
                    <h3 class="text-sm font-semibold text-ink-900 mb-2">Payments</h3>
                    <ul class="text-sm text-ink-600 space-y-1">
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
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="card p-4 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="field-label">Order status</label>
                    <select name="status" class="field-input text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label">Payment status</label>
                    <select name="payment_status" class="field-input text-sm">
                        @foreach ($paymentStatuses as $status)
                            <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label">Admin note</label>
                    <textarea name="admin_note" rows="4" class="field-input text-sm">{{ old('admin_note', $order->admin_note) }}</textarea>
                </div>

                <button type="submit" class="btn-primary w-full">Save changes</button>
            </form>
        </div>
    </div>
</x-admin-layout>
