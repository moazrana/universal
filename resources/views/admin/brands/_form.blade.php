@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="field-label" for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $brand->name ?? '') }}" required class="field-input">
    </div>

    <div>
        <label class="field-label" for="slug">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $brand->slug ?? '') }}"
            placeholder="auto-generated from name if left blank" class="field-input">
    </div>

    <div class="md:col-span-2">
        <label class="field-label" for="description">Description</label>
        <textarea name="description" id="description" rows="4" class="field-input">{{ old('description', $brand->description ?? '') }}</textarea>
    </div>

    <div>
        <label class="field-label" for="logo">Logo</label>
        <input type="file" name="logo" id="logo" accept="image/png,image/jpeg,image/webp" class="w-full text-sm text-ink-600">
        @if (! empty($brand->logo))
            <img src="{{ asset('storage/'.$brand->logo) }}" alt="" class="h-16 mt-2 rounded-lg ring-1 ring-ink-100">
        @endif
    </div>
</div>

<div class="mt-6">
    <button type="submit" class="btn-primary">Save</button>
</div>
