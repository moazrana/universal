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
                <a href="{{ route('admin.categories.index') }}" class="block hover:text-white">Categories</a>
                <a href="{{ route('admin.brands.index') }}" class="block hover:text-white">Brands</a>
                <a href="{{ route('admin.products.index') }}" class="block hover:text-white">Products</a>
                <a href="{{ route('admin.orders.index') }}" class="block hover:text-white">Orders</a>
                @role('admin')
                    <a href="{{ route('admin.settings.payments.edit') }}" class="block hover:text-white">Payment Settings</a>
                @endrole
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
                @if (session('status'))
                    <div class="mb-4 rounded bg-green-50 border border-green-200 text-green-800 px-4 py-2 text-sm">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 px-4 py-2 text-sm">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded bg-red-50 border border-red-200 text-red-800 px-4 py-2 text-sm">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
