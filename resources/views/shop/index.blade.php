@php
    $pageTitle = $category
        ? ($category->meta_title ?: $category->name.' in Pakistan | '.config('app.brand'))
        : 'Shop Lab Equipment, Glassware & Chemicals | '.config('app.brand');
    $pageDescription = $category
        ? ($category->meta_description
            ?: str($category->description ?? '')->squish()->limit(155)->value()
            ?: 'Shop '.$category->name.' online in Pakistan from '.config('app.brand').', Lahore. Genuine lab supplies with nationwide delivery.')
        : "Browse ".config('app.brand')."'s full range of laboratory and clinical supplies, equipment and chemicals.";
@endphp

<x-storefront-layout :title="$pageTitle" :meta-description="$pageDescription" :canonical="$canonical">
    @push('head')
        @if ($products->previousPageUrl())
            <link rel="prev" href="{{ $products->previousPageUrl() }}">
        @endif
        @if ($products->nextPageUrl())
            <link rel="next" href="{{ $products->nextPageUrl() }}">
        @endif
    @endpush

    <div class="bg-white border-b border-ink-100">
        <div class="mx-auto max-w-7xl px-4 pt-6 pb-8">
            <x-breadcrumbs :trail="$breadcrumbs" />

            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900">{{ $category->name ?? 'Shop All Products' }}</h1>

            @if ($category?->description)
                <p class="text-ink-600 max-w-3xl mt-2">{{ $category->description }}</p>
            @elseif ($category)
                <p class="text-ink-600 max-w-3xl mt-2">
                    Buy {{ str($category->name)->lower() }} online from {{ config('app.brand') }}, Lahore &mdash; {{ $products->total() }} {{ str('product')->plural($products->total()) }} with prices in PKR,
                    Cash on Delivery and delivery anywhere in Pakistan. Supplying school, university, hospital and industrial labs since {{ config('business.founded') }}.
                </p>
            @endif

            @if (! $category)
                <div class="flex flex-wrap gap-2 mt-5">
                    @foreach ($categories as $cat)
                        <a href="{{ route('category.show', $cat) }}" class="text-sm font-medium border border-ink-200 bg-white rounded-full px-3.5 py-1.5 hover:border-brand-400 hover:text-brand-700 transition-colors">{{ $cat->name }}</a>
                    @endforeach
                </div>
            @elseif ($category->children->isNotEmpty())
                <div class="flex flex-wrap gap-2 mt-5">
                    @foreach ($category->children as $child)
                        <a href="{{ route('category.show', $child) }}" class="text-sm font-medium border border-ink-200 bg-white rounded-full px-3.5 py-1.5 hover:border-brand-400 hover:text-brand-700 transition-colors">{{ $child->name }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <form method="GET" id="filter-form" class="md:col-span-1 h-fit card p-5 space-y-6 text-sm">
                <div class="flex items-center gap-2 text-ink-900 font-semibold">
                    <svg class="h-4 w-4 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75"/></svg>
                    Filters
                </div>

                <div>
                    <h2 class="field-label">Price (PKR)</h2>
                    <div class="flex items-center gap-2">
                        <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Min" class="field-input">
                        <span class="text-ink-400">&ndash;</span>
                        <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Max" class="field-input">
                    </div>
                </div>

                @if ($brands->isNotEmpty())
                    <div>
                        <h2 class="field-label">Brand</h2>
                        <div class="space-y-1.5">
                            @foreach ($brands as $brand)
                                <label class="flex items-center gap-2 text-ink-700">
                                    <input type="checkbox" name="brand[]" value="{{ $brand->id }}" @checked(in_array($brand->id, (array) request('brand', []))) class="rounded border-ink-300 text-brand-600 focus:ring-brand-500">
                                    {{ $brand->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="pt-1 border-t border-ink-100">
                    <label class="flex items-center gap-2 text-ink-700 pt-4">
                        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-ink-300 text-brand-600 focus:ring-brand-500">
                        In stock only
                    </label>
                </div>

                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <button type="submit" class="btn-primary w-full">Apply filters</button>
            </form>

            <script>
                (function () {
                    const form = document.getElementById('filter-form');
                    if (!form) return;

                    form.querySelectorAll('input[type="checkbox"], select').forEach((el) => {
                        el.addEventListener('change', () => form.requestSubmit());
                    });

                    let debounceTimer;
                    form.querySelectorAll('input[type="number"]').forEach((el) => {
                        el.addEventListener('input', () => {
                            clearTimeout(debounceTimer);
                            debounceTimer = setTimeout(() => form.requestSubmit(), 600);
                        });
                    });
                })();
            </script>

            <div class="md:col-span-3">
                <div class="flex items-center justify-between mb-5">
                    <p class="text-sm text-ink-500">{{ $products->total() }} products</p>
                    <form method="GET" id="sort-form" class="text-sm">
                        @foreach (request()->except('sort', 'page') as $key => $value)
                            @foreach ((array) $value as $v)
                                <input type="hidden" name="{{ $key }}{{ is_array($value) ? '[]' : '' }}" value="{{ $v }}">
                            @endforeach
                        @endforeach
                        <label for="sort" class="sr-only">Sort</label>
                        <select name="sort" id="sort" onchange="document.getElementById('sort-form').submit()" class="field-input py-1.5">
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                            <option value="name" @selected(request('sort') === 'name')>Name A&ndash;Z</option>
                        </select>
                    </form>
                </div>

                @if ($products->isEmpty())
                    <div class="card p-10 text-center">
                        <svg class="mx-auto h-10 w-10 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        <p class="mt-3 text-ink-500">No products match these filters.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-8">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>

    @if ($category)
        <section class="mx-auto max-w-7xl px-4 pb-4" aria-labelledby="buying-guide">
            <div class="card p-6 max-w-3xl">
                <h2 id="buying-guide" class="text-lg font-bold text-ink-900">Ordering {{ $category->name }} from {{ config('app.brand') }}</h2>
                <ul class="mt-3 space-y-2 text-sm text-ink-600 list-disc pl-5">
                    <li>Prices are in PKR, and Cash on Delivery is available on every order.</li>
                    <li>Orders are dispatched in 1&ndash;3 working days and delivered in 2&ndash;5 working days anywhere in Pakistan. Delivery is free on orders over PKR {{ number_format((float) config('shipping.free_shipping_threshold')) }} (<a href="{{ route('policies.delivery') }}" class="link-brand">delivery rates</a>).</li>
                    <li>Buying for a school, university, hospital or company lab? Send your full item list
                        @if (\App\Support\StructuredData::hasWhatsApp())
                        on <a href="{{ \App\Support\StructuredData::whatsAppUrl('Assalam o Alaikum, I need a quotation for '.$category->name.': ') }}" target="_blank" rel="noopener" class="link-brand">WhatsApp</a>
                        or
                        @endif
                        to <a href="mailto:{{ config('business.email') }}" class="link-brand">{{ config('business.email') }}</a> for one quotation.</li>
                    <li>Can't find an item? We source most laboratory equipment, glassware and chemicals on request.</li>
                </ul>
            </div>
        </section>
    @endif

    @php
        $collectionJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $category->name ?? 'Shop All Products',
            'url' => $canonical,
            'isPartOf' => ['@type' => 'WebSite', 'url' => route('home')],
            'mainEntity' => [
                '@type' => 'ItemList',
                'numberOfItems' => $products->total(),
                'itemListElement' => $products->getCollection()->values()->map(fn ($item, $i) => [
                    '@type' => 'ListItem',
                    'position' => ($products->firstItem() ?? 1) + $i,
                    'url' => route('product.show', $item),
                    'name' => $item->name,
                ])->all(),
            ],
        ];

        if ($category?->description) {
            $collectionJsonLd['description'] = str($category->description)->squish()->limit(300)->value();
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($collectionJsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
</x-storefront-layout>
