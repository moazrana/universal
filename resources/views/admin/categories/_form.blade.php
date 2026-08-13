@csrf
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="field-label" for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category->name ?? '') }}" required class="field-input">
    </div>

    <div>
        <label class="field-label" for="parent_id">Parent category</label>
        <select name="parent_id" id="parent_id" class="field-input">
            <option value="">— None —</option>
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id ?? '') == $parent->id)>{{ $parent->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="field-label" for="slug">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug ?? '') }}"
            placeholder="auto-generated from name if left blank" class="field-input">
    </div>

    <div>
        <label class="field-label" for="sort_order">Sort order</label>
        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="field-input">
    </div>

    <div class="md:col-span-2">
        <label class="field-label" for="description">Description</label>
        <textarea name="description" id="description" rows="4" class="field-input">{{ old('description', $category->description ?? '') }}</textarea>
        <p class="field-hint mt-1">150–300 words of genuinely useful, keyword-rich copy performs best for SEO.</p>
    </div>

    <div>
        <label class="field-label" for="meta_title">Meta title <span class="text-ink-400">(≤60 chars)</span></label>
        <input type="text" name="meta_title" id="meta_title" maxlength="60" value="{{ old('meta_title', $category->meta_title ?? '') }}" class="field-input">
    </div>

    <div>
        <label class="field-label" for="meta_description">Meta description <span class="text-ink-400">(≤155 chars)</span></label>
        <input type="text" name="meta_description" id="meta_description" maxlength="155" value="{{ old('meta_description', $category->meta_description ?? '') }}" class="field-input">
    </div>

    <div>
        <label class="field-label" for="image">Image</label>
        <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/webp" class="w-full text-sm text-ink-600">
        @if (! empty($category->image))
            <img src="{{ asset('storage/'.$category->image) }}" alt="" class="h-16 mt-2 rounded-lg ring-1 ring-ink-100">
        @endif
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $category->is_active ?? true)) class="checkbox-input">
        <label for="is_active" class="text-sm text-ink-700">Active</label>
    </div>
</div>

<div class="mt-6">
    <button type="submit" class="btn-primary">Save</button>
</div>
