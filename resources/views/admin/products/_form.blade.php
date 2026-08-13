@php
    $initialSpecs = [];
    if (old('spec_keys')) {
        foreach (old('spec_keys') as $i => $k) {
            $initialSpecs[] = ['key' => $k, 'value' => old('spec_values')[$i] ?? ''];
        }
    } elseif (! empty($product->specifications)) {
        foreach ($product->specifications as $k => $v) {
            $initialSpecs[] = ['key' => $k, 'value' => $v];
        }
    }
@endphp

@csrf

<h2 class="form-section-heading">Basic information</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div>
        <label class="field-label" for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required class="field-input">
    </div>
    <div>
        <label class="field-label" for="sku">SKU</label>
        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku ?? '') }}" required class="field-input">
    </div>
    <div>
        <label class="field-label" for="slug">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug ?? '') }}" placeholder="auto-generated from name if left blank" class="field-input">
    </div>
    <div>
        <label class="field-label" for="unit">Unit</label>
        <input type="text" name="unit" id="unit" value="{{ old('unit', $product->unit ?? '') }}" placeholder="e.g. 500 mL, each, pack of 100" class="field-input">
    </div>
    <div>
        <label class="field-label" for="category_id">Category</label>
        <select name="category_id" id="category_id" required class="field-input">
            <option value="">— Select —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="field-label" for="brand_id">Brand</label>
        <select name="brand_id" id="brand_id" class="field-input">
            <option value="">— None —</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id ?? '') == $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="field-label" for="short_description">Short description</label>
        <input type="text" name="short_description" id="short_description" maxlength="500" value="{{ old('short_description', $product->short_description ?? '') }}" class="field-input">
    </div>
    <div class="md:col-span-2">
        <label class="field-label" for="description">Description</label>
        <textarea name="description" id="description" rows="6" class="field-input">{{ old('description', $product->description ?? '') }}</textarea>
        <p class="field-hint mt-1">Write unique copy — never paste manufacturer text verbatim (duplicate content hurts rankings).</p>
    </div>
</div>

<h2 class="form-section-heading">Pricing &amp; stock</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div>
        <label class="field-label" for="price">Price (PKR)</label>
        <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" required class="field-input">
    </div>
    <div>
        <label class="field-label" for="sale_price">Sale price (PKR)</label>
        <input type="number" step="0.01" min="0" name="sale_price" id="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="stock_quantity">Stock quantity</label>
        <input type="number" min="0" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required class="field-input">
    </div>
    <div>
        <label class="field-label" for="stock_status">Stock status</label>
        <select name="stock_status" id="stock_status" required class="field-input">
            @foreach (['in_stock' => 'In stock', 'out_of_stock' => 'Out of stock', 'on_backorder' => 'On backorder', 'made_to_order' => 'Made to order'] as $value => $label)
                <option value="{{ $value }}" @selected(old('stock_status', $product->stock_status ?? 'in_stock') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center gap-2 mt-6">
        <input type="hidden" name="manage_stock" value="0">
        <input type="checkbox" name="manage_stock" id="manage_stock" value="1" @checked(old('manage_stock', $product->manage_stock ?? true)) class="checkbox-input">
        <label for="manage_stock" class="text-sm text-ink-700">Manage stock</label>
    </div>
</div>

<h2 class="form-section-heading">Chemical &amp; lab details</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div>
        <label class="field-label" for="cas_number">CAS number</label>
        <input type="text" name="cas_number" id="cas_number" value="{{ old('cas_number', $product->cas_number ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="chemical_formula">Chemical formula</label>
        <input type="text" name="chemical_formula" id="chemical_formula" value="{{ old('chemical_formula', $product->chemical_formula ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="purity_grade">Purity / grade</label>
        <input type="text" name="purity_grade" id="purity_grade" value="{{ old('purity_grade', $product->purity_grade ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="hazard_class">Hazard class</label>
        <input type="text" name="hazard_class" id="hazard_class" value="{{ old('hazard_class', $product->hazard_class ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="msds_file">MSDS / SDS (PDF)</label>
        <input type="file" name="msds_file" id="msds_file" accept="application/pdf" class="w-full text-sm text-ink-600">
        @if (! empty($product->msds_file))
            <p class="field-hint mt-1">A file is already on record.</p>
        @endif
    </div>
    <div class="flex flex-col gap-2 justify-center">
        <div class="flex items-center gap-2">
            <input type="hidden" name="is_restricted" value="0">
            <input type="checkbox" name="is_restricted" id="is_restricted" value="1" @checked(old('is_restricted', $product->is_restricted ?? false)) class="checkbox-input">
            <label for="is_restricted" class="text-sm text-ink-700">Restricted item (requires compliance review at checkout)</label>
        </div>
        <div class="flex items-center gap-2">
            <input type="hidden" name="requires_end_use_declaration" value="0">
            <input type="checkbox" name="requires_end_use_declaration" id="requires_end_use_declaration" value="1" @checked(old('requires_end_use_declaration', $product->requires_end_use_declaration ?? false)) class="checkbox-input">
            <label for="requires_end_use_declaration" class="text-sm text-ink-700">Requires end-use declaration</label>
        </div>
    </div>
</div>

<h2 class="form-section-heading">Specifications</h2>
<div class="mb-8" x-data="{ rows: {{ Illuminate\Support\Js::from($initialSpecs) }} }">
    <template x-for="(row, index) in rows" :key="index">
        <div class="flex gap-2 mb-2">
            <input type="text" :name="`spec_keys[${index}]`" x-model="row.key" placeholder="Spec name (e.g. Voltage)" class="field-input w-1/3 text-sm">
            <input type="text" :name="`spec_values[${index}]`" x-model="row.value" placeholder="Value" class="field-input flex-1 text-sm">
            <button type="button" @click="rows.splice(index, 1)" class="icon-btn-danger shrink-0" title="Remove">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </template>
    <button type="button" @click="rows.push({ key: '', value: '' })" class="text-sm font-medium link-brand">+ Add specification</button>
</div>

<h2 class="form-section-heading">Dimensions &amp; shipping</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div>
        <label class="field-label" for="weight_grams">Weight (g)</label>
        <input type="number" min="0" name="weight_grams" id="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="length_mm">Length (mm)</label>
        <input type="number" min="0" name="length_mm" id="length_mm" value="{{ old('length_mm', $product->length_mm ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="width_mm">Width (mm)</label>
        <input type="number" min="0" name="width_mm" id="width_mm" value="{{ old('width_mm', $product->width_mm ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="height_mm">Height (mm)</label>
        <input type="number" min="0" name="height_mm" id="height_mm" value="{{ old('height_mm', $product->height_mm ?? '') }}" class="field-input">
    </div>
</div>

<h2 class="form-section-heading">SEO</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div>
        <label class="field-label" for="meta_title">Meta title <span class="text-ink-400">(≤60 chars)</span></label>
        <input type="text" name="meta_title" id="meta_title" maxlength="60" value="{{ old('meta_title', $product->meta_title ?? '') }}" class="field-input">
    </div>
    <div>
        <label class="field-label" for="meta_description">Meta description <span class="text-ink-400">(≤155 chars)</span></label>
        <input type="text" name="meta_description" id="meta_description" maxlength="155" value="{{ old('meta_description', $product->meta_description ?? '') }}" class="field-input">
    </div>
    <div class="md:col-span-2">
        <label class="field-label" for="canonical_url">Canonical URL <span class="text-ink-400">(optional override)</span></label>
        <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $product->canonical_url ?? '') }}" class="field-input">
    </div>
</div>

<div class="flex items-center gap-6 mb-8">
    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="checkbox-input">
        <label for="is_active" class="text-sm text-ink-700">Active</label>
    </div>
    <div class="flex items-center gap-2">
        <input type="hidden" name="is_featured" value="0">
        <input type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false)) class="checkbox-input">
        <label for="is_featured" class="text-sm text-ink-700">Featured on homepage</label>
    </div>
</div>

<button type="submit" class="btn-primary">Save</button>
