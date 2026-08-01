@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} &middot; {{ config('app.name') }} Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 text-gray-900">
    <div class="min-h-screen flex">
        <aside class="w-56 bg-gray-900 text-gray-100 flex-shrink-0">
            <div class="px-4 py-4 flex items-center gap-2 font-semibold border-b border-gray-700">
                <x-mtc-icon class="h-7 w-auto text-white" />
                <span>{{ config('app.name') }}</span>
            </div>
            <nav class="p-4 space-y-2 text-sm" aria-label="Admin navigation">
                <a href="{{ route('admin.dashboard') }}" class="block hover:text-white">Dashboard</a>
            </nav>
        </aside>
        <div class="flex-1">
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
                <h1 class="text-lg font-semibold">{{ $title }}</h1>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-600 hover:text-gray-900">Log out</button>
                </form>
            </header>
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
