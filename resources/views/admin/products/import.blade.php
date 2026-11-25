<x-admin-layout title="Import Products">
    <p class="text-sm text-ink-500 mb-6">Upload a JSON file with a list of products to create them in one go. Products whose SKU already exists are skipped, never changed, except that one with no photo yet gets the row's <code>image_url</code> (so you can add photos by importing the same file again). Categories are matched by name; a missing one is created under Laboratory Equipment. When a row has an <code>image_url</code>, the image is downloaded and set as the product's main image.</p>

    <form method="POST" action="{{ route('admin.products.import.store') }}" enctype="multipart/form-data" class="card p-4 mb-6 flex flex-wrap items-end gap-3">
        @csrf
        <div class="flex-1 min-w-[240px]">
            <label class="field-label" for="file">Products file (.json)</label>
            <input type="file" name="file" id="file" accept=".json,application/json" class="field-input text-sm" required>
        </div>
        <button type="submit" class="btn-primary btn-sm">Import</button>
    </form>

    @if (session('importResults'))
        @php($results = collect(session('importResults')))
        <p class="text-sm text-ink-700 mb-3">{{ $results->where('status', 'created')->count() }} created, {{ $results->where('status', 'skipped')->count() }} skipped, {{ $results->where('status', 'failed')->count() }} failed.</p>

        <div class="table-wrap">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr>
                        <th class="th-admin">#</th>
                        <th class="th-admin">Name</th>
                        <th class="th-admin">SKU</th>
                        <th class="th-admin">Result</th>
                        <th class="th-admin">Image</th>
                        <th class="th-admin">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @foreach ($results as $result)
                        <tr class="hover:bg-ink-50">
                            <td class="td-admin text-ink-500">{{ $result['row'] }}</td>
                            <td class="td-admin font-medium text-ink-900">
                                @if ($result['product_id'])
                                    <a href="{{ route('admin.products.edit', $result['product_id']) }}" class="hover:underline">{{ $result['name'] }}</a>
                                @else
                                    {{ $result['name'] ?? '—' }}
                                @endif
                            </td>
                            <td class="td-admin text-ink-500 font-mono text-xs">{{ $result['sku'] ?? '—' }}</td>
                            <td class="td-admin"><span class="badge-neutral">{{ $result['status'] }}</span></td>
                            <td class="td-admin text-ink-500">{{ $result['image'] }}</td>
                            <td class="td-admin text-ink-500 text-xs">{{ implode(' ', $result['messages']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin-layout>
