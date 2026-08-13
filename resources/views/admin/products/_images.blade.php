<h2 class="form-section-heading">Images</h2>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach ($product->images as $image)
        <div class="rounded-xl ring-1 ring-ink-100 overflow-hidden bg-white">
            <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text }}" class="w-full h-32 object-cover bg-ink-50">
            <div class="p-2.5 text-xs">
                <p class="truncate text-ink-700" title="{{ $image->alt_text }}">{{ $image->alt_text }}</p>
                @if ($image->is_primary)
                    <span class="badge-sage mt-1">Primary</span>
                @endif
                <form method="POST" action="{{ route('admin.products.images.destroy', [$product, $image]) }}" onsubmit="return confirm('Remove this image?')" class="mt-1.5">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-700 font-medium">Remove</button>
                </form>
            </div>
        </div>
    @endforeach
</div>

<form method="POST" action="{{ route('admin.products.images.store', $product) }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
    @csrf
    <div>
        <label class="field-label" for="image">Image file</label>
        <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp" required class="text-sm text-ink-600">
    </div>
    <div class="flex-1 min-w-[200px]">
        <label class="field-label" for="alt_text">Alt text (required)</label>
        <input type="text" name="alt_text" id="alt_text" required class="field-input text-sm">
    </div>
    <div class="flex items-center gap-2 mb-2">
        <input type="checkbox" name="is_primary" id="is_primary" value="1" class="checkbox-input">
        <label for="is_primary" class="text-sm text-ink-700">Primary</label>
    </div>
    <button type="submit" class="btn-primary btn-sm">Add image</button>
</form>
