<x-admin-layout title="Products">
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.products.create') }}" class="inline-block bg-gray-900 text-white text-sm px-4 py-2 rounded">New Product</a>
    </div>

    <div class="bg-white rounded border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">SKU</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Stock</th>
                    <th class="px-4 py-2">Restricted</th>
                    <th class="px-4 py-2">Active</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-4 py-2">{{ $product->name }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $product->sku }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $product->category->name }}</td>
                        <td class="px-4 py-2">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</td>
                        <td class="px-4 py-2">{{ $product->stock_quantity }} &middot; {{ $product->stock_status }}</td>
                        <td class="px-4 py-2">{{ $product->is_restricted ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-2">{{ $product->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-2 text-right space-x-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</x-admin-layout>
