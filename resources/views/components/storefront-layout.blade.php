@props(['title' => null, 'metaDescription' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $metaDescription ?? "Marshal Trading Corporation — scientific laboratory equipment and chemicals supplier in Lahore, Pakistan, serving institutional and trade customers for over 40 years." }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white text-gray-900">
    <header class="border-b border-gray-200">
        <nav class="mx-auto max-w-7xl px-4 py-4 flex items-center justify-between" aria-label="Main navigation">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-semibold text-gray-900">
                <x-mtc-icon class="h-9 w-auto text-gray-900" />
                <span>{{ config('app.name') }}</span>
            </a>
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('home') }}">Home</a>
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
</body>
</html>
