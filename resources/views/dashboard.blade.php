<x-storefront-layout title="My Account | {{ config('app.brand') }}" robots="noindex, nofollow">
    <div class="mx-auto max-w-2xl px-4 py-12">
        <span class="section-eyebrow">My account</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mt-1 mb-2">Welcome, {{ auth()->user()->name }}</h1>
        <p class="text-ink-600 mb-8">Manage your account and pick up where you left off.</p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <a href="{{ route('shop') }}" class="card group p-5 hover:shadow-warm-lg hover:-translate-y-0.5 transition-all duration-150">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-600 group-hover:bg-brand-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25-3v3m0-3-3 3m3-3 3 3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                </div>
                <p class="font-semibold text-ink-900 mt-3">Shop</p>
                <p class="text-sm text-ink-500 mt-0.5">Browse the catalog</p>
            </a>
            <a href="{{ route('cart.index') }}" class="card group p-5 hover:shadow-warm-lg hover:-translate-y-0.5 transition-all duration-150">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-600 group-hover:bg-brand-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a1.125 1.125 0 0 0-1.083-1.362H5.106M7.5 14.25 5.106 5.272M6 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                </div>
                <p class="font-semibold text-ink-900 mt-3">Cart</p>
                <p class="text-sm text-ink-500 mt-0.5">View your cart</p>
            </a>
            <a href="{{ route('profile.edit') }}" class="card group p-5 hover:shadow-warm-lg hover:-translate-y-0.5 transition-all duration-150">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-brand-600 group-hover:bg-brand-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </div>
                <p class="font-semibold text-ink-900 mt-3">Profile</p>
                <p class="text-sm text-ink-500 mt-0.5">Update your account details</p>
            </a>
        </div>
    </div>
</x-storefront-layout>
