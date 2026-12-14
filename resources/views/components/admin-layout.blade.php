@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} &middot; {{ config('app.brand') }} Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-ink-50 text-ink-900">
    @php
        $navItems = [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
            ['route' => 'admin.categories.index', 'label' => 'Categories', 'icon' => 'M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-19.5 0v6a2.25 2.25 0 0 0 2.25 2.25h15a2.25 2.25 0 0 0 2.25-2.25v-6m-19.5 0V6.75A2.25 2.25 0 0 1 4.5 4.5h4.379a1.5 1.5 0 0 1 1.06.44l1.122 1.12a1.5 1.5 0 0 0 1.06.44H19.5a2.25 2.25 0 0 1 2.25 2.25v3.75'],
            ['route' => 'admin.brands.index', 'label' => 'Brands', 'icon' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z'],
            ['route' => 'admin.products.index', 'label' => 'Products', 'icon' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25-3v3m0-3-3 3m3-3 3 3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z'],
            ['route' => 'admin.orders.index', 'label' => 'Orders', 'icon' => 'M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185ZM9.75 9h.008v.008H9.75V9Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM14.25 12h.008v.008h-.008V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z'],
            ['route' => 'admin.contact-messages.index', 'label' => 'Messages', 'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75'],
            ['route' => 'admin.redirects.index', 'label' => 'Redirects', 'icon' => 'M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008ZM10.5 4.5 8.03 6.97a.75.75 0 0 0 0 1.06l2.47 2.47M13.5 4.5l2.47 2.47a.75.75 0 0 1 0 1.06L13.5 10.5m-9 6 2.47 2.47a.75.75 0 0 0 1.06 0L10.5 16.5m3 3 2.47-2.47a.75.75 0 0 0 0-1.06L13.5 13.5'],
        ];
    @endphp

    <div class="min-h-screen flex" x-data="{ sidebarOpen: false }">
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-30 w-60 bg-ink-950 text-ink-300 flex-shrink-0 flex flex-col transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="px-5 py-5 flex items-center gap-2.5 font-semibold border-b border-white/10 shrink-0">
                <x-brand-icon class="h-8 w-auto text-brand-400" />
                <span class="text-white leading-tight">{{ config('app.brand') }}<span class="block text-[11px] font-normal text-ink-400">Admin</span></span>
            </div>
            <nav class="flex-1 overflow-y-auto p-3 space-y-1 text-sm" aria-label="Admin navigation">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route'].'*'); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition-colors {{ $active ? 'bg-brand-600 text-white' : 'text-ink-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach

                @role('admin')
                    @php $active = request()->routeIs('admin.settings.*'); @endphp
                    <div class="pt-3 mt-3 border-t border-white/10">
                        <a href="{{ route('admin.settings.payments.edit') }}"
                            class="flex items-center gap-3 rounded-lg px-3 py-2.5 transition-colors {{ $active ? 'bg-brand-600 text-white' : 'text-ink-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5h-15A1.5 1.5 0 0 0 3 6v12a1.5 1.5 0 0 0 1.5 1.5Z"/></svg>
                            Payment Settings
                        </a>
                    </div>
                @endrole
            </nav>
            <div class="p-3 border-t border-white/10 shrink-0">
                <a href="{{ route('shop') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-ink-400 hover:bg-white/5 hover:text-white transition-colors" target="_blank">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    View storefront
                </a>
            </div>
        </aside>

        <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-ink-950/50 lg:hidden"></div>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-white border-b border-ink-100 px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden rounded-lg p-2 text-ink-500 hover:bg-ink-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                    </button>
                    <h1 class="text-lg font-bold text-ink-900">{{ $title }}</h1>
                </div>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:inline text-sm text-ink-500">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-ink-600 hover:text-brand-700">Log out</button>
                    </form>
                </div>
            </header>
            <main class="p-4 sm:p-6 flex-1 min-w-0">
                @if (session('status'))
                    <div class="mb-4 rounded-xl bg-sage-50 ring-1 ring-sage-200 text-sage-800 px-4 py-2.5 text-sm">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-2.5 text-sm">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-800 px-4 py-2.5 text-sm">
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
