<x-admin-layout title="Orders">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="card p-4 flex flex-wrap items-end gap-3 mb-6">
        <div>
            <label class="field-label" for="q">Search</label>
            <input type="text" name="q" id="q" value="{{ $filters['q'] ?? '' }}" placeholder="Order # / email / phone" class="field-input text-sm">
        </div>
        <div>
            <label class="field-label" for="status">Status</label>
            <select name="status" id="status" class="field-input text-sm">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary btn-sm">Filter</button>
        @if (($filters['q'] ?? '') || ($filters['status'] ?? ''))
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-ink-500 hover:text-ink-700">Clear</a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th class="th-admin">Order #</th>
                    <th class="th-admin">Placed</th>
                    <th class="th-admin">Customer</th>
                    <th class="th-admin">Total</th>
                    <th class="th-admin">Status</th>
                    <th class="th-admin">Payment</th>
                    <th class="th-admin"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse ($orders as $order)
                    <tr class="hover:bg-ink-50">
                        <td class="td-admin font-semibold text-ink-900">{{ $order->order_number }}</td>
                        <td class="td-admin text-ink-500">{{ $order->placed_at?->format('d M Y, H:i') }}</td>
                        <td class="td-admin text-ink-500">{{ $order->billing_address['email'] ?? '—' }}</td>
                        <td class="td-admin font-medium">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        <td class="td-admin"><x-status-badge :status="$order->status" /></td>
                        <td class="td-admin text-ink-500">
                            {{ strtoupper($order->payment_method ?? '—') }} &middot; {{ str_replace('_', ' ', $order->payment_status) }}
                        </td>
                        <td class="td-admin text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-semibold link-brand">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-ink-500">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
</x-admin-layout>
