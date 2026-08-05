@php
    $pageTitle = $product->meta_title ?: $product->name.' | '.config('app.name');
    $pageDescription = $product->meta_description ?: str($product->short_description ?? $product->description ?? '')->limit(155)->value();
    $price = $product->currentPrice();

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'sku' => $product->sku,
        'description' => $product->short_description ?: str($product->description ?? '')->limit(300)->value(),
        'image' => $product->images->map(fn ($img) => asset('storage/'.$img->path))->all(),
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => $product->currency,
            'price' => (string) $price,
            'availability' => $product->stock_status === 'in_stock'
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'url' => route('product.show', $product),
        ],
    ];

    if ($product->brand) {
        $jsonLd['brand'] = ['@type' => 'Brand', 'name' => $product->brand->name];
    }
@endphp

<x-storefront-layout :title="$pageTitle" :meta-description="$pageDescription" :canonical="$product->canonical_url">
    <div class="mx-auto max-w-7xl px-4 py-8">
        <x-breadcrumbs :trail="$breadcrumbs" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                @if ($product->images->isNotEmpty())
                    <img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->images->first()->alt_text }}" class="w-full rounded border border-gray-200">
                    @if ($product->images->count() > 1)
                        <div class="grid grid-cols-4 gap-2 mt-2">
                            @foreach ($product->images->skip(1) as $image)
                                <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text }}" class="w-full h-20 object-cover rounded border border-gray-200">
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="w-full aspect-[4/3] bg-gray-100 rounded"></div>
                @endif
            </div>

            <div>
                <h1 class="text-2xl font-bold">{{ $product->name }}</h1>

                <p class="text-sm text-gray-500 mt-1">
                    SKU: {{ $product->sku }}
                    @if ($product->brand) &middot; Brand: {{ $product->brand->name }} @endif
                    @if ($product->unit) &middot; {{ $product->unit }} @endif
                </p>

                <div class="mt-4 flex items-center gap-3">
                    @if ($product->isOnSale())
                        <span class="text-gray-400 line-through">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                        <span class="text-2xl font-bold">{{ $product->currency }} {{ number_format((float) $product->sale_price, 2) }}</span>
                    @else
                        <span class="text-2xl font-bold">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                    @endif
                </div>

                <p class="text-sm mt-1 {{ $product->stock_status === 'in_stock' ? 'text-green-700' : 'text-gray-500' }}">
                    {{ str($product->stock_status)->replace('_', ' ')->ucfirst() }}
                </p>

                @if ($product->cas_number || $product->chemical_formula || $product->purity_grade || $product->hazard_class || $product->is_restricted)
                    <div class="mt-6 border border-gray-200 rounded p-4 text-sm space-y-1">
                        <h2 class="font-semibold mb-2">Chemical information</h2>
                        @if ($product->cas_number)<p><span class="text-gray-500">CAS number:</span> {{ $product->cas_number }}</p>@endif
                        @if ($product->chemical_formula)<p><span class="text-gray-500">Formula:</span> {{ $product->chemical_formula }}</p>@endif
                        @if ($product->purity_grade)<p><span class="text-gray-500">Purity / grade:</span> {{ $product->purity_grade }}</p>@endif
                        @if ($product->hazard_class)<p><span class="text-gray-500">Hazard class:</span> {{ $product->hazard_class }}</p>@endif
                        @if ($product->msds_file)
                            <p class="pt-1"><a href="{{ route('product.msds', $product) }}" class="text-blue-600 hover:underline">Download MSDS / SDS</a></p>
                        @else
                            <p class="pt-1 text-gray-500">MSDS available on request.</p>
                        @endif
                        @if ($product->is_restricted)
                            <p class="pt-2 text-amber-700 bg-amber-50 border border-amber-200 rounded px-2 py-1">
                                Restricted item.
                            </p>
                        @endif
                    </div>
                @endif

                <form method="POST" action="{{ route('cart.items.store') }}" class="mt-6 flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <label for="quantity" class="sr-only">Quantity</label>
                    <input type="number" name="quantity" id="quantity" min="1" max="999" value="1" class="w-20 border-gray-300 rounded shadow-sm">
                    @if ($product->stock_status === 'in_stock')
                        <button type="submit" class="bg-gray-900 text-white text-sm px-4 py-2 rounded">Add to cart</button>
                    @else
                        <button type="button" disabled title="Currently unavailable" class="bg-gray-300 text-gray-600 text-sm px-4 py-2 rounded cursor-not-allowed">Add to cart</button>
                    @endif
                    <a href="mailto:info@marshaltrading.test?subject={{ urlencode('Quote request: '.$product->name.' ('.$product->sku.')') }}"
                        class="text-sm text-blue-600 hover:underline">Request a quote</a>
                </form>

                <div class="mt-6 text-sm text-gray-500 space-y-1">
                    <p>Genuine products &middot; MSDS provided on request &middot; Nationwide delivery across Pakistan</p>
                </div>
            </div>
        </div>

        @if ($product->description)
            <div class="prose max-w-3xl mt-12">
                <h2 class="text-lg font-semibold mb-2">Description</h2>
                <p class="whitespace-pre-line text-gray-700">{{ $product->description }}</p>
            </div>
        @endif

        @if (! empty($product->specifications))
            <div class="max-w-3xl mt-8">
                <h2 class="text-lg font-semibold mb-2">Specifications</h2>
                <table class="w-full text-sm border border-gray-200">
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($product->specifications as $key => $value)
                            <tr>
                                <td class="px-3 py-2 bg-gray-50 font-medium w-1/3">{{ $key }}</td>
                                <td class="px-3 py-2">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-lg font-semibold mb-4">Related products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($related as $item)
                        <x-product-card :product="$item" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
</x-storefront-layout>
