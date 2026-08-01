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

<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Basic information</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div>
        <label class="block text-sm font-medium mb-1" for="name">Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="sku">SKU</label>
        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku ?? '') }}" required class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="slug">Slug</label>
        <input type="text" name="slug" id="slug" value="{{ old('slug', $product->slug ?? '') }}" placeholder="auto-generated from name if left blank" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="unit">Unit</label>
        <input type="text" name="unit" id="unit" value="{{ old('unit', $product->unit ?? '') }}" placeholder="e.g. 500 mL, each, pack of 100" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="category_id">Category</label>
        <select name="category_id" id="category_id" required class="w-full border-gray-300 rounded shadow-sm">
            <option value="">— Select —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="brand_id">Brand</label>
        <select name="brand_id" id="brand_id" class="w-full border-gray-300 rounded shadow-sm">
            <option value="">— None —</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id ?? '') == $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1" for="short_description">Short description</label>
        <input type="text" name="short_description" id="short_description" maxlength="500" value="{{ old('short_description', $product->short_description ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1" for="description">Description</label>
        <textarea name="description" id="description" rows="6" class="w-full border-gray-300 rounded shadow-sm">{{ old('description', $product->description ?? '') }}</textarea>
        <p class="text-xs text-gray-500 mt-1">Write unique copy — never paste manufacturer text verbatim (duplicate content hurts rankings).</p>
    </div>
</div>

<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Pricing &amp; stock</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div>
        <label class="block text-sm font-medium mb-1" for="price">Price (PKR)</label>
        <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" required class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="sale_price">Sale price (PKR)</label>
        <input type="number" step="0.01" min="0" name="sale_price" id="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="stock_quantity">Stock quantity</label>
        <input type="number" min="0" name="stock_quantity" id="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" required class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="stock_status">Stock status</label>
        <select name="stock_status" id="stock_status" required class="w-full border-gray-300 rounded shadow-sm">
            @foreach (['in_stock' => 'In stock', 'out_of_stock' => 'Out of stock', 'on_backorder' => 'On backorder', 'made_to_order' => 'Made to order'] as $value => $label)
                <option value="{{ $value }}" @selected(old('stock_status', $product->stock_status ?? 'in_stock') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center gap-2 mt-6">
        <input type="hidden" name="manage_stock" value="0">
        <input type="checkbox" name="manage_stock" id="manage_stock" value="1" @checked(old('manage_stock', $product->manage_stock ?? true)) class="rounded border-gray-300">
        <label for="manage_stock" class="text-sm">Manage stock</label>
    </div>
</div>

<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Chemical &amp; lab details</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div>
        <label class="block text-sm font-medium mb-1" for="cas_number">CAS number</label>
        <input type="text" name="cas_number" id="cas_number" value="{{ old('cas_number', $product->cas_number ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="chemical_formula">Chemical formula</label>
        <input type="text" name="chemical_formula" id="chemical_formula" value="{{ old('chemical_formula', $product->chemical_formula ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="purity_grade">Purity / grade</label>
        <input type="text" name="purity_grade" id="purity_grade" value="{{ old('purity_grade', $product->purity_grade ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="hazard_class">Hazard class</label>
        <input type="text" name="hazard_class" id="hazard_class" value="{{ old('hazard_class', $product->hazard_class ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="msds_file">MSDS / SDS (PDF)</label>
        <input type="file" name="msds_file" id="msds_file" accept="application/pdf" class="w-full text-sm">
        @if (! empty($product->msds_file))
            <p class="text-xs text-gray-500 mt-1">A file is already on record.</p>
        @endif
    </div>
    <div class="flex flex-col gap-2 justify-center">
        <div class="flex items-center gap-2">
            <input type="hidden" name="is_restricted" value="0">
            <input type="checkbox" name="is_restricted" id="is_restricted" value="1" @checked(old('is_restricted', $product->is_restricted ?? false)) class="rounded border-gray-300">
            <label for="is_restricted" class="text-sm">Restricted item (requires compliance review at checkout)</label>
        </div>
        <div class="flex items-center gap-2">
            <input type="hidden" name="requires_end_use_declaration" value="0">
            <input type="checkbox" name="requires_end_use_declaration" id="requires_end_use_declaration" value="1" @checked(old('requires_end_use_declaration', $product->requires_end_use_declaration ?? false)) class="rounded border-gray-300">
            <label for="requires_end_use_declaration" class="text-sm">Requires end-use declaration</label>
        </div>
    </div>
</div>

<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Specifications</h2>
<div class="mb-8" x-data="{ rows: {{ Illuminate\Support\Js::from($initialSpecs) }} }">
    <template x-for="(row, index) in rows" :key="index">
        <div class="flex gap-2 mb-2">
            <input type="text" :name="`spec_keys[${index}]`" x-model="row.key" placeholder="Spec name (e.g. Voltage)" class="w-1/3 border-gray-300 rounded shadow-sm text-sm">
            <input type="text" :name="`spec_values[${index}]`" x-model="row.value" placeholder="Value" class="flex-1 border-gray-300 rounded shadow-sm text-sm">
            <button type="button" @click="rows.splice(index, 1)" class="text-red-600 text-sm px-2">Remove</button>
        </div>
    </template>
    <button type="button" @click="rows.push({ key: '', value: '' })" class="text-sm text-blue-600 hover:underline">+ Add specification</button>
</div>

<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Dimensions &amp; shipping</h2>
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div>
        <label class="block text-sm font-medium mb-1" for="weight_grams">Weight (g)</label>
        <input type="number" min="0" name="weight_grams" id="weight_grams" value="{{ old('weight_grams', $product->weight_grams ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="length_mm">Length (mm)</label>
        <input type="number" min="0" name="length_mm" id="length_mm" value="{{ old('length_mm', $product->length_mm ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="width_mm">Width (mm)</label>
        <input type="number" min="0" name="width_mm" id="width_mm" value="{{ old('width_mm', $product->width_mm ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="height_mm">Height (mm)</label>
        <input type="number" min="0" name="height_mm" id="height_mm" value="{{ old('height_mm', $product->height_mm ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
</div>

<h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">SEO</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div>
        <label class="block text-sm font-medium mb-1" for="meta_title">Meta title <span class="text-gray-400">(≤60 chars)</span></label>
        <input type="text" name="meta_title" id="meta_title" maxlength="60" value="{{ old('meta_title', $product->meta_title ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1" for="meta_description">Meta description <span class="text-gray-400">(≤155 chars)</span></label>
        <input type="text" name="meta_description" id="meta_description" maxlength="155" value="{{ old('meta_description', $product->meta_description ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1" for="canonical_url">Canonical URL <span class="text-gray-400">(optional override)</span></label>
        <input type="url" name="canonical_url" id="canonical_url" value="{{ old('canonical_url', $product->canonical_url ?? '') }}" class="w-full border-gray-300 rounded shadow-sm">
    </div>
</div>

<div class="flex items-center gap-6 mb-8">
    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="rounded border-gray-300">
        <label for="is_active" class="text-sm">Active</label>
    </div>
    <div class="flex items-center gap-2">
        <input type="hidden" name="is_featured" value="0">
        <input type="checkbox" name="is_featured" id="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false)) class="rounded border-gray-300">
        <label for="is_featured" class="text-sm">Featured on homepage</label>
    </div>
</div>

<button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded">Save</button>
