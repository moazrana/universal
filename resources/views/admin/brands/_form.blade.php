@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-sm font-medium mb-1" for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $brand->name ?? '') }}" required
            class="w-full border-gray-300 rounded shadow-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1" for="slug">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $brand->slug ?? '') }}"
            placeholder="auto-generated from name if left blank" class="w-full border-gray-300 rounded shadow-sm">
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1" for="description">Description</label>
        <textarea name="description" id="description" rows="4"
            class="w-full border-gray-300 rounded shadow-sm">{{ old('description', $brand->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1" for="logo">Logo</label>
        <input type="file" name="logo" id="logo" accept="image/png,image/jpeg,image/webp" class="w-full text-sm">
        @if (! empty($brand->logo))
            <img src="{{ asset('storage/'.$brand->logo) }}" alt="" class="h-16 mt-2 rounded border border-gray-200">
        @endif
    </div>
</div>

<div class="mt-6">
    <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded">Save</button>
</div>
