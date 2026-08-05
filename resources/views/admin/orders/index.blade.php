<x-admin-layout title="Orders">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-end gap-3 mb-4">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Search</label>
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Order # / email / phone"
                   class="rounded border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Status</label>
            <select name="status" class="rounded border-gray-300 text-sm">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded">Filter</button>
        @if (($filters['q'] ?? '') || ($filters['status'] ?? ''))
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-500 hover:underline">Clear</a>
        @endif
    </form>

    <div class="bg-white rounded border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-2">Order #</th>
                    <th class="px-4 py-2">Placed</th>
                    <th class="px-4 py-2">Customer</th>
                    <th class="px-4 py-2">Total</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Payment</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $order->order_number }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $order->placed_at?->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $order->billing_address['email'] ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-block px-2 py-0.5 rounded bg-gray-100 text-gray-700 text-xs">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                        </td>
                        <td class="px-4 py-2 text-gray-500">
                            {{ strtoupper($order->payment_method ?? '—') }} &middot; {{ str_replace('_', ' ', $order->payment_status) }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $orders->links() }}</div>
</x-admin-layout>
