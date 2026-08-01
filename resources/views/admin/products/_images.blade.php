<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Images</h2>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach ($product->images as $image)
        <div class="border border-gray-200 rounded overflow-hidden">
            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text }}" class="w-full h-32 object-cover">
            <div class="p-2 text-xs">
                <p class="truncate" title="{{ $image->alt_text }}">{{ $image->alt_text }}</p>
                @if ($image->is_primary)
                    <p class="text-green-600 font-medium">Primary</p>
                @endif
                <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Remove this image?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline mt-1">Remove</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
    @csrf
    <div>
        <label class="block text-sm font-medium mb-1" for="image">Image file</label>
        <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp" required class="text-sm">
    </div>
    <div class="flex-1 min-w-[200px]">
        <label class="block text-sm font-medium mb-1" for="alt_text">Alt text (required)</label>
        <input type="text" name="alt_text" id="alt_text" required class="w-full border-gray-300 rounded shadow-sm text-sm">
    </div>
    <div class="flex items-center gap-2 mb-2">
        <input type="checkbox" name="is_primary" id="is_primary" value="1" class="rounded border-gray-300">
        <label for="is_primary" class="text-sm">Primary</label>
    </div>
    <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded">Add image</button>
</form>
