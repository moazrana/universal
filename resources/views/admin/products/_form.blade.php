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

    // Variations: attribute rows (name + comma-separated values) and the
    // generated variation rows, seeded from old() on a failed validation
    // redisplay, else from the product's saved attributes/variations.
    if (old('attributes')) {
        $sourceAttributes = collect(old('attributes'))->map(fn ($row) => [
            'name' => $row['name'] ?? '',
            'valuesText' => implode(', ', $row['values'] ?? []),
        ])->all();
    } elseif (! empty($product?->productAttributes)) {
        $sourceAttributes = $product->productAttributes->map(fn ($attribute) => [
            'name' => $attribute->name,
            'valuesText' => $attribute->values->pluck('value')->implode(', '),
        ])->all();
    } else {
        $sourceAttributes = [];
    }

    // Flatten attribute rows into the same index order the server assigns
    // in ProductVariationService::sync(), so old('variations.*.attribute_value_indexes')
    // can be mapped back to readable attribute/value pairs on redisplay.
    $flatAttributeValues = [];
    foreach ($sourceAttributes as $row) {
        $name = trim($row['name']);
        $values = array_values(array_filter(array_map('trim', explode(',', $row['valuesText']))));
        if ($name === '' || empty($values)) {
            continue;
        }
        foreach ($values as $value) {
            $flatAttributeValues[] = ['attr' => $name, 'value' => $value];
        }
    }

    if (old('variations')) {
        $initialVariations = collect(old('variations'))->map(fn ($row) => [
            'id' => $row['id'] ?: null,
            'combo' => collect($row['attribute_value_indexes'] ?? [])
                ->map(fn ($i) => $flatAttributeValues[$i] ?? null)
                ->filter()
                ->values()
                ->all(),
            'sku' => $row['sku'] ?? '',
            'price' => $row['price'] ?? '',
            'sale_price' => $row['sale_price'] ?? '',
            'stock_quantity' => $row['stock_quantity'] ?? 0,
            'stock_status' => $row['stock_status'] ?? 'in_stock',
            'is_active' => isset($row['is_active']) && $row['is_active'] !== '0',
        ])->all();
    } elseif (! empty($product?->variations)) {
        $initialVariations = $product->variations->map(fn ($variation) => [
            'id' => $variation->id,
            'combo' => $variation->attributeValues->map(fn ($value) => [
                'attr' => $value->attribute->name,
                'value' => $value->value,
            ])->all(),
            'sku' => $variation->sku,
            'price' => (string) $variation->price,
            'sale_price' => $variation->sale_price !== null ? (string) $variation->sale_price : '',
            'stock_quantity' => $variation->stock_quantity,
            'stock_status' => $variation->stock_status,
            'is_active' => $variation->is_active,
        ])->all();
    } else {
        $initialVariations = [];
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
        <label class="field-label" for="sale_price">Discounted price (PKR)</label>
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

<h2 class="form-section-heading">Variations</h2>
<div class="mb-8"
    x-data="{
        attributeRows: {{ Illuminate\Support\Js::from($sourceAttributes) }},
        variations: {{ Illuminate\Support\Js::from($initialVariations) }},
        splitValues(text) {
            return (text || '').split(',').map(s => s.trim()).filter(Boolean);
        },
        flatIndexFor(attr, value) {
            let idx = 0;
            for (const row of this.attributeRows) {
                const name = (row.name || '').trim();
                const values = this.splitValues(row.valuesText);
                if (! name || ! values.length) continue;
                for (const v of values) {
                    if (name === attr && v === value) return idx;
                    idx++;
                }
            }
            return null;
        },
        generate() {
            const attrs = this.attributeRows
                .map(r => ({ name: (r.name || '').trim(), values: this.splitValues(r.valuesText) }))
                .filter(r => r.name && r.values.length);
            if (! attrs.length) { this.variations = []; return; }
            let combos = [[]];
            attrs.forEach(attr => {
                const next = [];
                combos.forEach(combo => attr.values.forEach(v => next.push([...combo, { attr: attr.name, value: v }])));
                combos = next;
            });
            const keyOf = combo => combo.map(c => c.attr + '::' + c.value).join('|');
            const existing = {};
            this.variations.forEach(v => existing[keyOf(v.combo)] = v);
            this.variations = combos.map(combo => existing[keyOf(combo)] ?? {
                id: null,
                combo,
                sku: '',
                price: '',
                sale_price: '',
                stock_quantity: 0,
                stock_status: 'in_stock',
                is_active: true,
            });
        },
    }">
    <p class="field-hint mb-3">Define attributes such as Size or Color below, then generate a priced, stocked row for every combination. Leave this empty for a simple, single-price product.</p>

    <div class="space-y-2 mb-4">
        <template x-for="(row, ai) in attributeRows" :key="ai">
            <div class="flex gap-2">
                <input type="text" x-model="row.name" placeholder="Attribute (e.g. Size)" class="field-input w-1/4 text-sm">
                <input type="text" x-model="row.valuesText" placeholder="Values, comma separated (e.g. 500ml, 1L, 5L)" class="field-input flex-1 text-sm">
                <button type="button" @click="attributeRows.splice(ai, 1)" class="icon-btn-danger shrink-0" title="Remove">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
                <input type="hidden" :name="`attributes[${ai}][name]`" :value="row.name">
                <template x-for="(v, vi) in splitValues(row.valuesText)" :key="vi">
                    <input type="hidden" :name="`attributes[${ai}][values][${vi}]`" :value="v">
                </template>
            </div>
        </template>
        <button type="button" @click="attributeRows.push({ name: '', valuesText: '' })" class="text-sm font-medium link-brand">+ Add attribute</button>
    </div>

    <button type="button" @click="generate()" x-show="attributeRows.length" class="btn-secondary mb-4">Generate variation rows</button>

    <div class="overflow-x-auto" x-show="variations.length">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-ink-500">
                    <th class="pb-2 pr-3 font-medium">Options</th>
                    <th class="pb-2 pr-3 font-medium">SKU</th>
                    <th class="pb-2 pr-3 font-medium">Price</th>
                    <th class="pb-2 pr-3 font-medium">Discounted price</th>
                    <th class="pb-2 pr-3 font-medium">Stock</th>
                    <th class="pb-2 pr-3 font-medium">Status</th>
                    <th class="pb-2 pr-3 font-medium">Active</th>
                    <th class="pb-2"></th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(row, vi) in variations" :key="vi">
                    <tr class="border-t border-ink-100">
                        <td class="py-2 pr-3 font-medium text-ink-700 whitespace-nowrap">
                            <span x-text="row.combo.map(c => c.value).join(' / ')"></span>
                            <input type="hidden" :name="`variations[${vi}][id]`" :value="row.id ?? ''">
                            <input type="hidden" :name="`variations[${vi}][manage_stock]`" value="1">
                            <template x-for="(pair, pi) in row.combo" :key="pi">
                                <input type="hidden" :name="`variations[${vi}][attribute_value_indexes][${pi}]`" :value="flatIndexFor(pair.attr, pair.value)">
                            </template>
                        </td>
                        <td class="py-2 pr-3"><input type="text" x-model="row.sku" :name="`variations[${vi}][sku]`" class="field-input text-sm w-32"></td>
                        <td class="py-2 pr-3"><input type="number" step="0.01" min="0" x-model="row.price" :name="`variations[${vi}][price]`" class="field-input text-sm w-24"></td>
                        <td class="py-2 pr-3"><input type="number" step="0.01" min="0" x-model="row.sale_price" :name="`variations[${vi}][sale_price]`" class="field-input text-sm w-24"></td>
                        <td class="py-2 pr-3"><input type="number" min="0" x-model="row.stock_quantity" :name="`variations[${vi}][stock_quantity]`" class="field-input text-sm w-20"></td>
                        <td class="py-2 pr-3">
                            <select x-model="row.stock_status" :name="`variations[${vi}][stock_status]`" class="field-input text-sm">
                                @foreach (['in_stock' => 'In stock', 'out_of_stock' => 'Out of stock', 'on_backorder' => 'On backorder', 'made_to_order' => 'Made to order'] as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="py-2 pr-3 text-center">
                            <input type="checkbox" x-model="row.is_active" class="checkbox-input">
                            <input type="hidden" :name="`variations[${vi}][is_active]`" :value="row.is_active ? '1' : '0'">
                        </td>
                        <td class="py-2">
                            <button type="button" @click="variations.splice(vi, 1)" class="icon-btn-danger" title="Remove">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </button>
                        </td>
                    </tr>
                </template>
            </tbody>
        </table>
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
