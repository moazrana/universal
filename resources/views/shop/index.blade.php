@php
    $pageTitle = $category
        ? ($category->meta_title ?: $category->name.' | '.config('app.name'))
        : 'Shop All Products | '.config('app.name');
    $pageDescription = $category
        ? ($category->meta_description ?: str($category->description ?? '')->limit(155)->value())
        : "Browse Marshal Trading Corporation's full range of laboratory equipment and chemicals.";
@endphp

<x-storefront-layout :title="$pageTitle" :meta-description="$pageDescription">
    @push('head')
        @if ($products->previousPageUrl())
            <link rel="prev" href="{{ $products->previousPageUrl() }}">
        @endif
        @if ($products->nextPageUrl())
            <link rel="next" href="{{ $products->nextPageUrl() }}">
        @endif
    @endpush

    <div class="mx-auto max-w-7xl px-4 py-8">
        <x-breadcrumbs :trail="$breadcrumbs" />

        <h1 class="text-2xl font-bold mb-2">{{ $category->name ?? 'Shop All Products' }}</h1>

        @if ($category?->description)
            <p class="text-gray-600 max-w-3xl mb-6">{{ $category->description }}</p>
        @endif

        @if (! $category)
            <div class="flex flex-wrap gap-2 mb-8">
                @foreach ($categories as $cat)
                    <a href="{{ route('category.show', $cat) }}" class="text-sm border border-gray-300 rounded-full px-3 py-1 hover:bg-gray-50">{{ $cat->name }}</a>
                @endforeach
            </div>
        @elseif ($category->children->isNotEmpty())
            <div class="flex flex-wrap gap-2 mb-8">
                @foreach ($category->children as $child)
                    <a href="{{ route('category.show', $child) }}" class="text-sm border border-gray-300 rounded-full px-3 py-1 hover:bg-gray-50">{{ $child->name }}</a>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <form method="GET" id="filter-form" class="md:col-span-1 space-y-6 text-sm">
                <div>
                    <h2 class="font-semibold mb-2">Price (PKR)</h2>
                    <div class="flex items-center gap-2">
                        <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Min" class="w-full border-gray-300 rounded shadow-sm text-sm">
                        <span>–</span>
                        <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Max" class="w-full border-gray-300 rounded shadow-sm text-sm">
                    </div>
                </div>

                @if ($brands->isNotEmpty())
                    <div>
                        <h2 class="font-semibold mb-2">Brand</h2>
                        <div class="space-y-1">
                            @foreach ($brands as $brand)
                                <label class="flex items-center gap-2">
                                    <input type="checkbox" name="brand[]" value="{{ $brand->id }}" @checked(in_array($brand->id, (array) request('brand', [])))>
                                    {{ $brand->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))>
                        In stock only
                    </label>
                </div>

                @if ($purityGrades->isNotEmpty())
                    <div>
                        <h2 class="font-semibold mb-2">Purity / grade</h2>
                        <select name="purity_grade" class="w-full border-gray-300 rounded shadow-sm text-sm">
                            <option value="">Any</option>
                            @foreach ($purityGrades as $grade)
                                <option value="{{ $grade }}" @selected(request('purity_grade') === $grade)>{{ $grade }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                @if ($hazardClasses->isNotEmpty())
                    <div>
                        <h2 class="font-semibold mb-2">Hazard class</h2>
                        <select name="hazard_class" class="w-full border-gray-300 rounded shadow-sm text-sm">
                            <option value="">Any</option>
                            @foreach ($hazardClasses as $class)
                                <option value="{{ $class }}" @selected(request('hazard_class') === $class)>{{ $class }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded text-sm">Apply filters</button>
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
                <div class="flex items-center justify-between mb-4">
                    <p class="text-sm text-gray-500">{{ $products->total() }} products</p>
                    <form method="GET" id="sort-form" class="text-sm">
                        @foreach (request()->except('sort', 'page') as $key => $value)
                            @foreach ((array) $value as $v)
                                <input type="hidden" name="{{ $key }}{{ is_array($value) ? '[]' : '' }}" value="{{ $v }}">
                            @endforeach
                        @endforeach
                        <label for="sort" class="sr-only">Sort</label>
                        <select name="sort" id="sort" onchange="document.getElementById('sort-form').submit()" class="border-gray-300 rounded shadow-sm">
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Newest</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                            <option value="name" @selected(request('sort') === 'name')>Name A–Z</option>
                        </select>
                    </form>
                </div>

                @if ($products->isEmpty())
                    <p class="text-gray-500">No products match these filters.</p>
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
</x-storefront-layout>
