<x-admin-layout title="Brands">
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.brands.create') }}" class="inline-block bg-gray-900 text-white text-sm px-4 py-2 rounded">New Brand</a>
    </div>

    <div class="bg-white rounded border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Slug</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($brands as $brand)
                    <tr>
                        <td class="px-4 py-2">{{ $brand->name }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $brand->slug }}</td>
                        <td class="px-4 py-2 text-right space-x-3">
                            <a href="{{ route('admin.brands.edit', $brand) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="inline" onsubmit="return confirm('Delete this brand?')">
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

    <div class="mt-4">{{ $brands->links() }}</div>
</x-admin-layout>
