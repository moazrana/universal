@props(['title' => null, 'metaDescription' => null, 'canonical' => null, 'robots' => 'index, follow'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $metaDescription ?? "Marshal Trading Corporation — scientific laboratory equipment and chemicals supplier in Lahore, Pakistan, serving institutional and trade customers for over 40 years." }}">
    <meta name="robots" content="{{ $robots }}">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @stack('head')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white text-gray-900">
    <header class="border-b border-gray-200">
        <nav class="mx-auto max-w-7xl px-4 py-4 flex flex-wrap items-center justify-between gap-3" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                <x-mtc-icon class="h-9 w-auto text-gray-900" />
                <span>{{ config('app.name') }}</span>
            </a>
            <form action="{{ route('search') }}" method="GET" role="search" class="order-3 w-full sm:order-none sm:w-auto sm:flex-1 sm:max-w-md">
                <label for="q" class="sr-only">Search products</label>
                <input type="search" name="q" id="q" value="{{ request('q') }}" placeholder="Search by product, SKU, or CAS number"
                    class="w-full border-gray-300 rounded shadow-sm text-sm">
            </form>
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('shop') }}">Shop</a>
                <a href="{{ route('cart.index') }}">Cart @if ($cartItemCount > 0)<span class="text-gray-500">({{ $cartItemCount }})</span>@endif</a>
                @auth
                    <a href="{{ route('dashboard') }}">My Account</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-200 mt-16">
        <div class="mx-auto max-w-7xl px-4 py-10 text-sm text-gray-600">
            <p class="font-semibold text-gray-900">{{ config('app.name') }}</p>
            <p>Serving Pakistan's laboratories since 1986 &mdash; genuine products, MSDS provided, nationwide delivery.</p>
            <address class="not-italic mt-2">
                Lahore, Pakistan &middot; <a href="tel:+924200000000">+92 42 0000 0000</a> &middot; <a href="mailto:info@marshaltrading.test">info@marshaltrading.test</a>
            </address>
        </div>
    </footer>

    @php
        $orgJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => config('app.name'),
            'foundingDate' => '1986',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Lahore',
                'addressCountry' => 'PK',
            ],
            'telephone' => '+924200000000',
            'email' => 'info@marshaltrading.test',
            'url' => route('home'),
        ];

        $websiteJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('app.name'),
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => route('search').'?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgJsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($websiteJsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
</body>
</html>
