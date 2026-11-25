<x-storefront-layout
    title="Shop Lab Equipment Online in Pakistan | Marshal Trading Corporation"
    meta-description="Shop lab equipment, glassware and laboratory chemicals online from Marshal Trading Corporation, Lahore. Supplying Pakistan's labs since 1986 with genuine products and nationwide delivery.">
    {{-- Hero --}}
    <div class="relative overflow-hidden bg-ink-950">
        <div class="absolute inset-0">
            <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-brand-700/30 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-sage-700/20 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 py-20 sm:py-28 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="section-eyebrow text-brand-300">Trusted since 1986</span>
                <h1 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white max-w-xl">
                    Genuine laboratory equipment &amp; chemicals, trusted by Pakistan's institutions
                </h1>
                <p class="mt-5 text-ink-300 max-w-lg leading-relaxed">
                    Marshal Trading Corporation has served universities, hospitals, research labs, and QC labs across
                    Pakistan for over 40 years &mdash; genuine products and nationwide delivery.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('shop') }}" class="btn-primary">
                        Browse the catalog
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('faq') }}" class="btn-outline-invert">Read the FAQ</a>
                </div>
            </div>

            <div class="hidden lg:flex justify-center">
                <div class="relative flex h-72 w-72 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10">
                    <div class="flex h-52 w-52 items-center justify-center rounded-full bg-white/5 ring-1 ring-white/10">
                        <x-mtc-icon class="h-28 w-auto text-brand-300" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Trust strip --}}
    <div class="mx-auto max-w-7xl px-4 -mt-8 sm:-mt-10 relative z-10">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ([
                ['icon' => 'M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z', 'value' => '40+', 'label' => 'Years serving Pakistan\'s labs'],
                ['icon' => 'M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 1 1 1.4-1.4l2.8 2.8 6.8-6.8a1 1 0 0 1 1.4 0Z', 'value' => 'Genuine', 'label' => 'Products, sourced directly'],
                ['icon' => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286Z', 'value' => 'Trusted', 'label' => 'By universities & labs'],
                ['icon' => 'm8.25 18.75 7.5-7.5 7.5 7.5m-15-6 7.5-7.5 7.5 7.5', 'value' => 'Nationwide', 'label' => 'Delivery across Pakistan'],
            ] as $stat)
                <div class="card p-5 text-center">
                    <svg class="mx-auto h-6 w-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/></svg>
                    <p class="mt-2 text-lg font-bold text-ink-900">{{ $stat['value'] }}</p>
                    <p class="text-xs text-ink-500">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    @if ($categories->isNotEmpty())
        <div class="mx-auto max-w-7xl px-4 py-16">
            <div class="flex items-end justify-between mb-6">
                <div>
                    <span class="section-eyebrow">Browse</span>
                    <h2 class="text-2xl font-bold text-ink-900 mt-1">Shop by category</h2>
                </div>
                <a href="{{ route('shop') }}" class="hidden sm:inline-flex items-center gap-1 text-sm font-semibold link-brand">
                    View all products
                </a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach ($categories as $category)
                    <a href="{{ route('category.show', $category) }}" class="card group p-5 text-center hover:shadow-warm-lg hover:-translate-y-0.5 transition-all duration-150">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-brand-50 text-brand-600 group-hover:bg-brand-100">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25-3v3m0-3-3 3m3-3 3 3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                        </div>
                        <span class="mt-3 block text-sm font-semibold text-ink-800">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($featured->isNotEmpty())
        <div class="bg-white border-y border-ink-100">
            <div class="mx-auto max-w-7xl px-4 py-16">
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <span class="section-eyebrow">Handpicked</span>
                        <h2 class="text-2xl font-bold text-ink-900 mt-1">Featured products</h2>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($featured as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="mx-auto max-w-7xl px-4 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">
            <div class="lg:col-span-2">
                <span class="section-eyebrow">Our story</span>
                <h2 class="text-2xl font-bold text-ink-900 mt-1 mb-4">Why Marshal Trading Corporation</h2>
                <p class="text-ink-600 leading-relaxed">
                    For over 40 years, Marshal Trading Corporation has supplied laboratory equipment and chemicals to
                    universities, hospitals, research institutions, and QC labs across Pakistan. That longevity means
                    genuine, correctly stored, correctly documented products, with nationwide delivery backed by a company institutions have trusted for
                    decades.
                </p>
            </div>
            <div class="rounded-2xl bg-brand-50 ring-1 ring-brand-100 p-6">
                <p class="font-semibold text-ink-900">Need a quote for a bulk or institutional order?</p>
                <p class="mt-2 text-sm text-ink-600">Our team can put together pricing for large or recurring lab orders.</p>
                <a href="#contact" class="mt-4 inline-flex btn-primary btn-sm">Send us a message</a>
            </div>
        </div>
    </div>

    <x-contact-form />
</x-storefront-layout>
