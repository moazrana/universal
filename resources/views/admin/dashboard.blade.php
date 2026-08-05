<x-admin-layout title="Dashboard">
    <p class="text-gray-600 mb-6">Welcome, {{ auth()->user()->name }}.</p>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Today's orders</p>
            <p class="text-2xl font-semibold">{{ $todayOrderCount }}</p>
        </div>
        <div class="bg-white rounded border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Today's revenue</p>
            <p class="text-2xl font-semibold">PKR {{ number_format((float) $todayRevenue, 2) }}</p>
        </div>
        <div class="bg-white rounded border border-gray-200 p-4">
            <p class="text-xs text-gray-500">Pending COD confirmations</p>
            <p class="text-2xl font-semibold">{{ $pendingCodCount }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-6">
        <div class="bg-white rounded border border-gray-200 overflow-hidden">
            <h2 class="px-4 py-3 border-b border-gray-200 text-sm font-semibold">Recent orders</h2>
            <table class="w-full text-sm text-left">
                <tbody class="divide-y divide-gray-100">
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-2">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline">{{ $order->order_number }}</a>
                            </td>
                            <td class="px-4 py-2 text-gray-500">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                            <td class="px-4 py-2 text-right">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-gray-500">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded border border-gray-200 overflow-hidden">
            <h2 class="px-4 py-3 border-b border-gray-200 text-sm font-semibold">Low stock</h2>
            <table class="w-full text-sm text-left">
                <tbody class="divide-y divide-gray-100">
                    @forelse ($lowStockProducts as $product)
                        <tr>
                            <td class="px-4 py-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">{{ $product->name }}</a>
                            </td>
                            <td class="px-4 py-2 text-right text-gray-500">{{ $product->stock_quantity }} left</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-gray-500">Nothing low on stock.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
