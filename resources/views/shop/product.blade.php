@php
    $pageTitle = $product->meta_title ?: $product->name.' Price in Pakistan | '.config('app.brand');
    $pageDescription = $product->meta_description
        ?: str($product->short_description ?: $product->description ?: '')->squish()->limit(155)->value()
        ?: 'Buy '.$product->name.' online in Pakistan from '.config('app.brand').', Lahore. Genuine lab supplies with nationwide delivery.';
    $price = $product->currentPrice();
    $range = $product->priceRange();

    $productUrl = route('product.show', $product);

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        '@id' => $productUrl.'#product',
        'name' => $product->name,
        'url' => $productUrl,
        'sku' => $product->sku,
        'description' => $product->short_description ?: str($product->description ?? '')->squish()->limit(300)->value() ?: $product->name,
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => $product->currency,
            'price' => (string) $price,
            'availability' => $product->stock_status === 'in_stock'
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'url' => $productUrl,
        ] + \App\Support\StructuredData::offerExtras((float) $price),
    ];

    if ($product->images->isNotEmpty()) {
        $jsonLd['image'] = $product->images->map(fn ($img) => asset('storage/'.$img->path))->all();
    }

    if ($product->category) {
        $jsonLd['category'] = $product->category->name;
    }

    if ($product->brand) {
        $jsonLd['brand'] = ['@type' => 'Brand', 'name' => $product->brand->name];
    }

    // Spec rows as PropertyValue pairs: machine-readable facts (capacity,
    // material, range...) that search and AI answer engines can quote.
    if (! empty($product->specifications)) {
        $jsonLd['additionalProperty'] = collect($product->specifications)
            ->filter(fn ($value, $key) => filled($key) && filled($value) && is_scalar($value))
            ->map(fn ($value, $key) => ['@type' => 'PropertyValue', 'name' => (string) $key, 'value' => (string) $value])
            ->values()
            ->all();
    }

    $whatsAppOrderUrl = \App\Support\StructuredData::whatsAppUrl(
        'Assalam o Alaikum, I want to order: '.$product->name.' (SKU '.$product->sku.'). '.$productUrl
    );

    if ($product->has_variations) {
        // One Offer per active variation — valid schema.org (offers accepts
        // an array), and gives each SKU/price combination its own listing.
        $jsonLd['offers'] = $product->variations->map(fn ($variation) => [
            '@type' => 'Offer',
            'sku' => $variation->sku,
            'name' => $variation->label(),
            'priceCurrency' => $product->currency,
            'price' => (string) $variation->currentPrice(),
            'availability' => $variation->inStock()
                ? 'https://schema.org/InStock'
                : 'https://schema.org/OutOfStock',
            'url' => $productUrl,
        ] + \App\Support\StructuredData::offerExtras((float) $variation->currentPrice()))->values()->all();

        $variationAttributes = $product->productAttributes->map(fn ($attribute) => [
            'id' => $attribute->id,
            'name' => $attribute->name,
            'values' => $attribute->values->map(fn ($value) => ['id' => $value->id, 'value' => $value->value])->all(),
        ])->all();

        $variationMap = [];
        foreach ($product->variations as $variation) {
            $key = $variation->attributeValues->pluck('id')->sort()->values()->implode('-');
            $variationMap[$key] = [
                'id' => $variation->id,
                'sku' => $variation->sku,
                'currentPrice' => (string) $variation->currentPrice(),
                'price' => number_format((float) $variation->price, 2),
                'salePrice' => number_format((float) $variation->currentPrice(), 2),
                'onSale' => $variation->isOnSale(),
                'inStock' => $variation->inStock(),
                'stockLabel' => str($variation->stock_status)->replace('_', ' ')->ucfirst()->value(),
            ];
        }
    }
@endphp

@php
    $shareImage = $product->images->first();
@endphp

@push('head')
    <meta property="product:price:amount" content="{{ number_format((float) $price, 2, '.', '') }}">
    <meta property="product:price:currency" content="PKR">
@endpush

<x-storefront-layout
    :title="$pageTitle"
    :meta-description="$pageDescription"
    :canonical="$product->canonical_url"
    og-type="product"
    :og-image="$shareImage?->url()"
    :og-image-alt="$shareImage?->alt_text ?: $product->name"
>
    <div class="mx-auto max-w-7xl px-4 py-8">
        <x-breadcrumbs :trail="$breadcrumbs" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div>
                @if ($product->images->isNotEmpty())
                    <img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->images->first()->alt_text }}"
                        width="800" height="600" fetchpriority="high" decoding="async"
                        class="w-full aspect-[4/3] object-cover rounded-2xl ring-1 ring-ink-100 bg-ink-50">
                    @if ($product->images->count() > 1)
                        <div class="grid grid-cols-4 gap-2 mt-2">
                            @foreach ($product->images->skip(1) as $image)
                                <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt_text }}"
                                    width="150" height="80" loading="lazy" decoding="async"
                                    class="w-full h-20 object-cover rounded-lg ring-1 ring-ink-100 bg-ink-50">
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="w-full aspect-[4/3] bg-ink-100 rounded-2xl flex items-center justify-center">
                        <svg class="h-12 w-12 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3 15.75A2.25 2.25 0 0 0 5.25 18h13.5A2.25 2.25 0 0 0 21 15.75V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75v9Z" /></svg>
                    </div>
                @endif
            </div>

            <div>
                @if ($product->brand)
                    <p class="text-xs font-semibold uppercase tracking-wide text-brand-600">{{ $product->brand->name }}</p>
                @endif
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mt-1">{{ $product->name }}</h1>

                <p class="text-sm text-ink-500 mt-2" @if ($product->has_variations) x-data="{ sku: null }" @variation-selected.window="sku = $event.detail ? $event.detail.sku : null" @endif>
                    SKU: <span @if ($product->has_variations) x-text="sku ?? @js($product->sku)" @endif>{{ $product->sku }}</span>
                    @if ($product->unit) &middot; {{ $product->unit }} @endif
                </p>

                @unless ($product->has_variations)
                    <div class="mt-5 flex items-center gap-3">
                        @if ($product->isOnSale())
                            <span class="text-ink-400 line-through">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                            <span class="text-3xl font-extrabold text-ink-900">{{ $product->currency }} {{ number_format((float) $product->sale_price, 2) }}</span>
                            <span class="badge-brand">On sale</span>
                        @else
                            <span class="text-3xl font-extrabold text-ink-900">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                        @endif
                    </div>

                    @if ($product->stock_status === 'in_stock')
                        <span class="badge-sage mt-3 w-fit">In stock</span>
                    @else
                        <span class="badge-neutral mt-3 w-fit">{{ str($product->stock_status)->replace('_', ' ')->ucfirst() }}</span>
                    @endif
                @else
                    {{-- Server-rendered range is the default (no-JS / crawlers); once a
                         full combination is picked below, the picker broadcasts the
                         matching variation and this block swaps to its exact price. --}}
                    <div class="mt-5" x-data="{ variation: null }" @variation-selected.window="variation = $event.detail">
                        <div x-show="! variation" class="text-3xl font-extrabold text-ink-900">
                            {{ $product->currency }} {{ number_format((float) $range['min'], 2) }}
                            @if ($range['min'] !== $range['max'])
                                &ndash; {{ number_format((float) $range['max'], 2) }}
                            @endif
                        </div>
                        <div x-show="variation" x-cloak class="flex items-center gap-3">
                            <template x-if="variation && variation.onSale">
                                <span class="text-ink-400 line-through" x-text="@js($product->currency) + ' ' + variation.price"></span>
                            </template>
                            <span class="text-3xl font-extrabold text-ink-900" x-text="variation ? @js($product->currency) + ' ' + variation.salePrice : ''"></span>
                            <template x-if="variation && variation.onSale">
                                <span class="badge-brand">On sale</span>
                            </template>
                        </div>
                    </div>
                @endunless

                @if ($product->is_restricted)
                    <div class="mt-6 rounded-2xl bg-ink-50 ring-1 ring-ink-100 p-4 text-sm space-y-1.5">
                        <h2 class="font-semibold text-ink-900 mb-2 flex items-center gap-2">
                            <svg class="h-4 w-4 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 0 1-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 0 1 4.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0 1 12 15a9.065 9.065 0 0 0-6.23-.696L5 14.5m14.8.8 1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0 1 12 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
                            Chemical information
                        </h2>
                        @if ($product->is_restricted)
                            <p class="pt-2 !mt-3 text-amber-800 bg-amber-50 ring-1 ring-amber-200 rounded-lg px-3 py-2 flex items-center gap-2">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                                Restricted item.
                            </p>
                        @endif
                    </div>
                @endif

                @if ($product->has_variations)
                    <div x-data="{
                            attributes: {{ Illuminate\Support\Js::from($variationAttributes) }},
                            variationMap: {{ Illuminate\Support\Js::from($variationMap) }},
                            selected: {},
                            get variation() {
                                const ids = this.attributes.map(a => this.selected[a.id]).filter(v => v !== undefined && v !== '');
                                if (ids.length !== this.attributes.length) return null;
                                const key = ids.map(Number).sort((a, b) => a - b).join('-');
                                return this.variationMap[key] ?? null;
                            },
                        }" x-effect="$dispatch('variation-selected', variation)" class="mt-4">
                        <div class="space-y-3 mb-4">
                            <template x-for="attribute in attributes" :key="attribute.id">
                                <div>
                                    <label class="field-label" x-text="attribute.name"></label>
                                    <select x-model="selected[attribute.id]" class="field-input">
                                        <option value="" x-text="'Choose ' + attribute.name"></option>
                                        <template x-for="value in attribute.values" :key="value.id">
                                            <option :value="value.id" x-text="value.value"></option>
                                        </template>
                                    </select>
                                </div>
                            </template>
                        </div>

                        <p class="mb-4">
                            <span class="badge-sage" x-show="variation && variation.inStock">In stock</span>
                            <span class="badge-neutral" x-show="variation && !variation.inStock" x-text="variation ? variation.stockLabel : ''"></span>
                            <span class="text-sm text-ink-500" x-show="!variation">Select every option to see availability.</span>
                        </p>

                        <form method="POST" action="{{ route('cart.items.store') }}" class="flex flex-wrap items-center gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="product_variation_id" :value="variation ? variation.id : ''">
                            <label for="quantity" class="sr-only">Quantity</label>
                            <input type="number" name="quantity" id="quantity" min="1" max="999" value="1" class="field-input w-20 text-center">
                            <button type="submit" class="btn-primary" :disabled="! variation || ! variation.inStock"
                                :class="{ 'opacity-50 cursor-not-allowed': ! variation || ! variation.inStock }">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a1.125 1.125 0 0 0-1.083-1.362H5.106M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                                Add to cart
                            </button>
                            <a rel="nofollow" href="{{ route('home', ['subject' => 'Quote request: '.$product->name.' ('.$product->sku.')']) }}#contact"
                                class="text-sm font-semibold link-brand">Request a quote</a>
                        </form>
                    </div>
                @else
                    <form method="POST" action="{{ route('cart.items.store') }}" class="mt-6 flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <label for="quantity" class="sr-only">Quantity</label>
                        <input type="number" name="quantity" id="quantity" min="1" max="999" value="1" class="field-input w-20 text-center">
                        @if ($product->stock_status === 'in_stock')
                            <button type="submit" class="btn-primary">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a1.125 1.125 0 0 0-1.083-1.362H5.106M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                                Add to cart
                            </button>
                        @else
                            <button type="button" disabled title="Currently unavailable" class="btn-primary opacity-50 cursor-not-allowed">Add to cart</button>
                        @endif
                        <a rel="nofollow" href="{{ route('home', ['subject' => 'Quote request: '.$product->name.' ('.$product->sku.')']) }}#contact"
                            class="text-sm font-semibold link-brand">Request a quote</a>
                    </form>
                @endif

                @if (\App\Support\StructuredData::hasWhatsApp())
                <a href="{{ $whatsAppOrderUrl }}" target="_blank" rel="noopener nofollow"
                    class="mt-4 inline-flex items-center gap-2 rounded-full bg-[#25D366] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1ebe5b] transition-colors">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Z"/></svg>
                    Order or ask on WhatsApp
                </a>
                @endif

                <ul class="mt-6 text-sm text-ink-600 space-y-1.5">
                    <li>Cash on Delivery across Pakistan &middot; dispatch in 1&ndash;3 working days</li>
                    <li>Free delivery on orders over PKR {{ number_format((float) config('shipping.free_shipping_threshold')) }} &middot; <a href="{{ route('policies.delivery') }}" class="link-brand">delivery rates</a></li>
                    <li>Institutional / bulk order? Send your full list for one quotation.</li>
                </ul>

                @if ($product->category)
                    <p class="mt-4 text-sm">
                        <a href="{{ route('category.show', $product->category) }}" class="link-brand font-semibold">See all {{ $product->category->name }} &rarr;</a>
                    </p>
                @endif

                <div class="mt-6 text-sm text-ink-500 flex items-center gap-2">
                    <svg class="h-4 w-4 text-sage-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    Genuine products &middot; Nationwide delivery across Pakistan
                </div>
            </div>
        </div>

        @if ($product->description)
            <div class="max-w-3xl mt-14">
                <h2 class="text-lg font-bold text-ink-900 mb-3">Description</h2>
                <p class="whitespace-pre-line text-ink-600 leading-relaxed">{{ $product->description }}</p>
            </div>
        @endif

        @if (! empty($product->specifications))
            <div class="max-w-3xl mt-10">
                <h2 class="text-lg font-bold text-ink-900 mb-3">Specifications</h2>
                <div class="card overflow-hidden">
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-ink-100">
                            @foreach ($product->specifications as $key => $value)
                                <tr>
                                    <td class="px-4 py-2.5 bg-ink-50 font-medium text-ink-700 w-1/3">{{ $key }}</td>
                                    <td class="px-4 py-2.5 text-ink-700">{{ $value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        @if ($related->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-lg font-bold text-ink-900 mb-4">Related products</h2>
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
