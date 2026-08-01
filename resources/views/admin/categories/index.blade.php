<x-admin-layout title="Categories">
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.categories.create') }}" class="inline-block bg-gray-900 text-white text-sm px-4 py-2 rounded">New Category</a>
    </div>

    <div class="bg-white rounded border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Parent</th>
                    <th class="px-4 py-2">Slug</th>
                    <th class="px-4 py-2">Active</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($categories as $category)
                    <tr>
                        <td class="px-4 py-2">{{ $category->name }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $category->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-2 text-gray-500">{{ $category->slug }}</td>
                        <td class="px-4 py-2">{{ $category->is_active ? 'Yes' : 'No' }}</td>
                        <td class="px-4 py-2 text-right space-x-3">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete this category?')">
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

    <div class="mt-4">{{ $categories->links() }}</div>
</x-admin-layout>
