<x-admin-layout title="Products">
    <div class="flex justify-end gap-2 mb-4">
        <a href="{{ route('admin.products.import') }}" class="btn-secondary btn-sm">Import</a>
        <a href="{{ route('admin.products.create') }}" class="btn-primary btn-sm">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Product
        </a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="card p-4 flex flex-wrap items-end gap-3 mb-6">
        <div>
            <label class="field-label" for="q">Search</label>
            <input type="text" name="q" id="q" value="{{ $filters['q'] ?? '' }}" placeholder="Name / SKU" class="field-input text-sm">
        </div>
        <div>
            <label class="field-label" for="category">Category</label>
            <select name="category" id="category" class="field-input text-sm">
                <option value="">All</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) ($filters['category'] ?? '') === (string) $category->id)>{{ $category->parent_id ? '— ' : '' }}{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label" for="brand">Brand</label>
            <select name="brand" id="brand" class="field-input text-sm">
                <option value="">All</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" @selected((string) ($filters['brand'] ?? '') === (string) $brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label" for="stock_status">Stock</label>
            <select name="stock_status" id="stock_status" class="field-input text-sm">
                <option value="">All</option>
                @foreach ($stockStatuses as $status)
                    <option value="{{ $status }}" @selected(($filters['stock_status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label" for="active">Status</label>
            <select name="active" id="active" class="field-input text-sm">
                <option value="">All</option>
                <option value="1" @selected(($filters['active'] ?? '') === '1')>Active</option>
                <option value="0" @selected(($filters['active'] ?? '') === '0')>Inactive</option>
            </select>
        </div>
        <div>
            <label class="field-label" for="images">Images</label>
            <select name="images" id="images" class="field-input text-sm">
                <option value="">All</option>
                <option value="with" @selected(($filters['images'] ?? '') === 'with')>With images</option>
                <option value="without" @selected(($filters['images'] ?? '') === 'without')>No images</option>
            </select>
        </div>
        <div>
            <label class="field-label" for="price_min">Price (PKR)</label>
            <div class="flex items-center gap-1">
                <input type="number" name="price_min" id="price_min" min="0" step="any" value="{{ $filters['price_min'] ?? '' }}" placeholder="Min" class="field-input text-sm w-24">
                <span class="text-ink-400">–</span>
                <input type="number" name="price_max" id="price_max" min="0" step="any" value="{{ $filters['price_max'] ?? '' }}" placeholder="Max" class="field-input text-sm w-24" aria-label="Maximum price">
            </div>
        </div>
        <div>
            <label class="field-label" for="sort">Sort</label>
            <select name="sort" id="sort" class="field-input text-sm">
                @foreach ($sorts as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['sort'] ?? 'name') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary btn-sm">Filter</button>
        @if (collect($filters)->except('sort')->isNotEmpty())
            <a href="{{ route('admin.products.index') }}" class="text-sm text-ink-500 hover:text-ink-700">Clear</a>
        @endif
    </form>

    <p class="text-sm text-ink-500 mb-3">{{ number_format($products->total()) }} {{ str('product')->plural($products->total()) }}</p>

    <div class="table-wrap">
        <table class="w-full text-sm text-left">
            <thead>
                <tr>
                    <th class="th-admin">Name</th>
                    <th class="th-admin">SKU</th>
                    <th class="th-admin">Category</th>
                    <th class="th-admin">Price</th>
                    <th class="th-admin">Stock</th>
                    <th class="th-admin">Restricted</th>
                    <th class="th-admin">Active</th>
                    <th class="th-admin"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @foreach ($products as $product)
                    <tr class="hover:bg-ink-50">
                        <td class="td-admin font-medium text-ink-900">{{ $product->name }}</td>
                        <td class="td-admin text-ink-500 font-mono text-xs">{{ $product->sku }}</td>
                        <td class="td-admin text-ink-500">{{ $product->category->name }}</td>
                        <td class="td-admin">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</td>
                        <td class="td-admin text-ink-500">{{ $product->stock_quantity }} &middot; {{ str($product->stock_status)->replace('_', ' ') }}</td>
                        <td class="td-admin">
                            @if ($product->is_restricted)
                                <span class="badge-amber">Restricted</span>
                            @else
                                <span class="text-ink-400">—</span>
                            @endif
                        </td>
                        <td class="td-admin">
                            @if ($product->is_active)
                                <span class="badge-sage">Active</span>
                            @else
                                <span class="badge-neutral">Inactive</span>
                            @endif
                        </td>
                        <td class="td-admin text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.products.edit', $product) }}" class="icon-btn" title="Edit">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/></svg>
                                </a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-btn-danger" title="Delete">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                @if ($products->isEmpty())
                    <tr>
                        <td colspan="8" class="td-admin text-center text-ink-500">No products match these filters.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</x-admin-layout>
