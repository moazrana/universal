@props(['title' => null, 'metaDescription' => null, 'canonical' => null, 'robots' => 'index, follow', 'ogType' => 'website', 'ogImage' => null, 'ogImageAlt' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.brand') }}</title>
    <meta name="description" content="{{ $metaDescription ?: config('app.brand')." — laboratory and clinical supplies in Lahore, Pakistan: scientific equipment, glassware and chemicals for institutional and trade customers." }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    @php
        $shareTitle = $title ?? config('app.brand');
        $shareDescription = $metaDescription ?: 'Laboratory and clinical supplies in Lahore, Pakistan: scientific equipment, glassware and chemicals.';
        $shareImage = $ogImage ?: asset('images/og-default.png');
    @endphp
    <meta property="og:site_name" content="{{ config('app.brand') }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $shareTitle }}">
    <meta property="og:description" content="{{ $shareDescription }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:alt" content="{{ $ogImageAlt ?: config('app.brand') }}">
    @unless ($ogImage)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endunless
    <meta property="og:locale" content="en_PK">
    <meta name="twitter:card" content="{{ $ogImage ? 'summary' : 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $shareTitle }}">
    <meta name="twitter:description" content="{{ $shareDescription }}">
    <meta name="twitter:image" content="{{ $shareImage }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @stack('head')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-ink-50 text-ink-900">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

    <div class="bg-brand-900 text-brand-50 text-xs">
        <div class="mx-auto max-w-7xl px-4 py-2 flex flex-wrap items-center justify-center sm:justify-between gap-1">
            <p class="flex items-center gap-1.5">
                <svg class="h-3.5 w-3.5 text-brand-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 0 1 1 1v.09a7.5 7.5 0 0 1 6.91 6.91H17a1 1 0 1 1 0 2h-.09A7.5 7.5 0 0 1 10 17.91V18a1 1 0 1 1-2 0v-.09A7.5 7.5 0 0 1 1.09 11H1a1 1 0 1 1 0-2h.09A7.5 7.5 0 0 1 8 2.09V2a1 1 0 0 1 1-1Z"/></svg>
                <span>Laboratory &amp; clinical supplies &mdash; genuine products, nationwide delivery.</span>
            </p>
            <div class="hidden sm:flex items-center gap-4">
                <a href="tel:{{ config('business.phone.e164') }}" class="hover:text-white">{{ config('business.phone.display') }}</a>
                @if (\App\Support\StructuredData::hasWhatsApp())
                <a href="{{ \App\Support\StructuredData::whatsAppUrl() }}" target="_blank" rel="noopener" class="flex items-center gap-1 hover:text-white">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm5.8 14.16c-.24.68-1.4 1.3-1.93 1.36-.5.06-1.13.08-1.83-.12-.42-.12-.96-.31-1.65-.6-2.9-1.25-4.79-4.17-4.94-4.36-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.6.83 2.06.9 2.21.07.15.12.32.02.52-.1.19-.15.32-.29.49-.15.18-.31.4-.44.53-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.65-.08.18-.2.76-.88.96-1.19.2-.3.4-.25.68-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.07.13.07.75-.17 1.43Z"/></svg>
                    WhatsApp: {{ config('business.whatsapp.display') }}
                </a>
                @endif
            </div>
        </div>
    </div>

    <header
        x-data="{ mobileOpen: false }"
        class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-ink-100"
    >
        <nav class="mx-auto max-w-7xl px-4" aria-label="Main navigation">
            <div class="flex items-center justify-between gap-4 py-3">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <x-brand-icon class="h-9 w-auto text-brand-700" />
                    <span class="leading-tight">
                        <span class="block font-bold text-ink-900 tracking-tight">{{ config('app.brand') }}</span>
                        <span class="hidden sm:block text-[11px] font-medium text-ink-500">{{ config('business.tagline') }}</span>
                    </span>
                </a>

                <form action="{{ route('search') }}" method="GET" role="search" class="hidden md:flex flex-1 max-w-md">
                    <label for="q" class="sr-only">Search products</label>
                    <div class="relative w-full">
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"/></svg>
                        <input type="search" name="q" id="q" value="{{ request('q') }}" placeholder="Search by product name or SKU"
                            class="field-input rounded-full pl-9 text-sm">
                    </div>
                </form>

                <div class="hidden md:flex items-center gap-6 text-sm font-medium text-ink-700">
                    <a href="{{ route('shop') }}" class="hover:text-brand-700">Shop</a>
                    <a href="{{ route('faq') }}" class="hover:text-brand-700">FAQ</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:text-brand-700">My Account</a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="relative flex items-center gap-1.5 rounded-full bg-ink-900 text-white pl-3.5 pr-4 py-2 hover:bg-brand-700 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a1.125 1.125 0 0 0-1.083-1.362H5.106M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                        Cart
                        @if ($cartItemCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-500 px-1 text-[10px] font-bold text-white">{{ $cartItemCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="flex md:hidden items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="relative rounded-full bg-ink-900 text-white p-2.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a1.125 1.125 0 0 0-1.083-1.362H5.106M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                        @if ($cartItemCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-500 px-1 text-[10px] font-bold text-white">{{ $cartItemCount }}</span>
                        @endif
                    </a>
                    <button type="button" @click="mobileOpen = !mobileOpen" class="rounded-lg p-2.5 text-ink-700 hover:bg-ink-100" :aria-expanded="mobileOpen" aria-label="Toggle menu">
                        <svg x-cloak x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                        <svg x-cloak x-show="mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <div x-cloak x-show="mobileOpen" x-transition class="md:hidden pb-4">
                <form action="{{ route('search') }}" method="GET" role="search" class="mb-3">
                    <label for="q-mobile" class="sr-only">Search products</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-ink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z"/></svg>
                        <input type="search" name="q" id="q-mobile" value="{{ request('q') }}" placeholder="Search products or SKU"
                            class="field-input rounded-full pl-9 text-sm">
                    </div>
                </form>
                <div class="flex flex-col divide-y divide-ink-100 rounded-xl ring-1 ring-ink-100 overflow-hidden text-sm font-medium text-ink-700 bg-white">
                    <a href="{{ route('shop') }}" class="px-4 py-3 hover:bg-ink-50">Shop</a>
                    <a href="{{ route('faq') }}" class="px-4 py-3 hover:bg-ink-50">FAQ</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-3 hover:bg-ink-50">My Account</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="mt-20 bg-ink-950 text-ink-300">
        <div class="mx-auto max-w-7xl px-4 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <x-brand-icon class="h-8 w-auto text-brand-400" />
                    <span class="font-bold text-white">{{ config('app.brand') }}</span>
                </a>
                <p class="mt-4 text-sm leading-relaxed text-ink-400">
                    {{ config('business.tagline') }} &mdash; genuine products, nationwide delivery from Lahore.
                </p>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white mb-4">Shop</h2>
                <ul class="space-y-2.5 text-sm">
                    @foreach ($footerCategories as $footerCategory)
                        <li><a href="{{ route('category.show', $footerCategory) }}" class="hover:text-white">{{ $footerCategory->name }}</a></li>
                    @endforeach
                    <li><a href="{{ route('shop') }}" class="hover:text-white">All products</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white">FAQ</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white">Your cart</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white mb-4">Why Universal</h2>
                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-center gap-2"><svg class="h-4 w-4 text-sage-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 1 1 1.4-1.4l2.8 2.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg> Genuine, sourced directly</li>
                    <li class="flex items-center gap-2"><svg class="h-4 w-4 text-sage-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 1 1 1.4-1.4l2.8 2.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg> Nationwide delivery</li>
                    <li class="flex items-center gap-2"><svg class="h-4 w-4 text-sage-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 1 1 1.4-1.4l2.8 2.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/></svg> Trusted by labs and clinics</li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-semibold text-white mb-4">Contact</h2>
                <address class="not-italic text-sm space-y-2.5">
                    <p class="flex items-center gap-2"><svg class="h-4 w-4 text-ink-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                        @if (config('business.map_url'))
                            <a href="{{ config('business.map_url') }}" target="_blank" rel="noopener" class="hover:text-white">{{ \App\Support\StructuredData::addressLine() }}</a>
                        @else
                            <span>{{ \App\Support\StructuredData::addressLine() }}</span>
                        @endif
                    </p>
                    @if ($footerHours = \App\Support\StructuredData::openingHoursLine())
                        <p class="flex items-center gap-2"><svg class="h-4 w-4 text-ink-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg> {{ $footerHours }}</p>
                    @endif
                    <p class="flex items-center gap-2"><svg class="h-4 w-4 text-ink-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h1.5a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a2.25 2.25 0 0 0-2.288.58l-.723.723a11.25 11.25 0 0 1-5.694-5.694l.723-.723a2.25 2.25 0 0 0 .58-2.288L6.963 3.852a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 5.25v1.5Z"/></svg> <a href="tel:{{ config('business.phone.e164') }}" class="hover:text-white">{{ config('business.phone.display') }}</a></p>
                    @if (\App\Support\StructuredData::hasWhatsApp())
                    <p class="flex items-center gap-2"><svg class="h-4 w-4 text-ink-500 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm5.8 14.16c-.24.68-1.4 1.3-1.93 1.36-.5.06-1.13.08-1.83-.12-.42-.12-.96-.31-1.65-.6-2.9-1.25-4.79-4.17-4.94-4.36-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.6.83 2.06.9 2.21.07.15.12.32.02.52-.1.19-.15.32-.29.49-.15.18-.31.4-.44.53-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.65-.08.18-.2.76-.88.96-1.19.2-.3.4-.25.68-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.07.13.07.75-.17 1.43Z"/></svg> <a href="{{ \App\Support\StructuredData::whatsAppUrl() }}" target="_blank" rel="noopener" class="hover:text-white">WhatsApp: {{ config('business.whatsapp.display') }}</a></p>
                    @endif
                    <p class="flex items-center gap-2"><svg class="h-4 w-4 text-ink-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg> <a href="mailto:{{ config('business.email') }}" class="hover:text-white">{{ config('business.email') }}</a></p>
                </address>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mx-auto max-w-7xl px-4 py-5 text-xs text-ink-500 flex flex-wrap items-center justify-between gap-2">
                <p>&copy; {{ now()->year }} {{ config('app.brand') }}. All rights reserved.</p>
                <nav aria-label="Policies" class="flex flex-wrap items-center gap-3">
                    @foreach (\App\Support\PolicyPages::links() as $routeName => $label)
                        <a href="{{ route($routeName) }}" class="hover:text-white">{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
        </div>
    </footer>

    @php
        $orgJsonLd = \App\Support\StructuredData::localBusiness();

        $websiteJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.brand'),
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    @if (\App\Support\StructuredData::hasWhatsApp())
    <a href="{{ \App\Support\StructuredData::whatsAppUrl('Assalam o Alaikum, I found you on your website and want to ask about: ') }}"
        target="_blank" rel="noopener"
        class="fixed bottom-4 right-4 z-40 flex items-center gap-2 rounded-full bg-[#25D366] px-4 py-3 text-sm font-semibold text-white shadow-lg hover:bg-[#1ebe5b] transition-colors"
        aria-label="Chat with us on WhatsApp">
        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2c-5.46 0-9.9 4.44-9.9 9.9 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38c1.45.79 3.08 1.21 4.79 1.21 5.46 0 9.9-4.44 9.9-9.9S17.5 2 12.04 2Zm5.8 14.16c-.24.68-1.4 1.3-1.93 1.36-.5.06-1.13.08-1.83-.12-.42-.12-.96-.31-1.65-.6-2.9-1.25-4.79-4.17-4.94-4.36-.14-.2-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.6.83 2.06.9 2.21.07.15.12.32.02.52-.1.19-.15.32-.29.49-.15.18-.31.4-.44.53-.15.15-.3.31-.13.6.17.3.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.36 1.45.3.15.47.12.65-.08.18-.2.76-.88.96-1.19.2-.3.4-.25.68-.15.27.1 1.73.82 2.03.97.3.15.5.22.57.35.07.13.07.75-.17 1.43Z"/></svg>
        <span class="hidden sm:inline">Order on WhatsApp</span>
    </a>
    @endif

    <script type="application/ld+json">{!! json_encode($orgJsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($websiteJsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
</body>
</html>
