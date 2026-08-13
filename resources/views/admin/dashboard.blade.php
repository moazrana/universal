<x-admin-layout title="Dashboard">
    <p class="text-ink-600 mb-6">Welcome, {{ auth()->user()->name }}.</p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-600 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185Z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-ink-500">Today's orders</p>
                    <p class="text-2xl font-bold text-ink-900">{{ $todayOrderCount }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sage-50 text-sage-600 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182.553-.44 1.278-.659 2.003-.659.725 0 1.45.22 2.003.659l.797.6M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-ink-500">Today's revenue</p>
                    <p class="text-2xl font-bold text-ink-900">PKR {{ number_format((float) $todayRevenue, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-50 text-amber-600 shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-ink-500">Pending COD confirmations</p>
                    <p class="text-2xl font-bold text-ink-900">{{ $pendingCodCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="table-wrap">
            <h2 class="px-4 py-3 border-b border-ink-100 text-sm font-semibold text-ink-900">Recent orders</h2>
            <table class="w-full text-sm text-left">
                <tbody class="divide-y divide-ink-100">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-ink-50">
                            <td class="td-admin">
                                <a href="{{ route('admin.orders.show', $order) }}" class="link-brand font-medium">{{ $order->order_number }}</a>
                            </td>
                            <td class="td-admin text-ink-500">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                            <td class="td-admin text-right font-medium">{{ $order->currency }} {{ number_format((float) $order->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-8 text-center text-ink-500">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-wrap">
            <h2 class="px-4 py-3 border-b border-ink-100 text-sm font-semibold text-ink-900">Low stock</h2>
            <table class="w-full text-sm text-left">
                <tbody class="divide-y divide-ink-100">
                    @forelse ($lowStockProducts as $product)
                        <tr class="hover:bg-ink-50">
                            <td class="td-admin">
                                <a href="{{ route('admin.products.edit', $product) }}" class="link-brand font-medium">{{ $product->name }}</a>
                            </td>
                            <td class="td-admin text-right text-ink-500">{{ $product->stock_quantity }} left</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-8 text-center text-ink-500">Nothing low on stock.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
