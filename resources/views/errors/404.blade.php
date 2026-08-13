@php
    $popularCategories = \App\Models\Category::whereNull('parent_id')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->take(8)
        ->get();
@endphp

<x-storefront-layout title="{{ 'Page not found | '.config('app.name') }}" robots="noindex, follow">
    <div class="mx-auto max-w-2xl px-4 py-20 text-center">
        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-brand-50 text-brand-600 mb-6">
            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        </div>
        <h1 class="text-3xl font-extrabold tracking-tight text-ink-900 mb-2">Page not found</h1>
        <p class="text-ink-600 mb-8">The page you're looking for doesn't exist, may have moved, or the link may be out of date. Try searching, or jump to a category below.</p>

        <form action="{{ route('search') }}" method="GET" role="search" class="max-w-md mx-auto mb-10">
            <label for="q" class="sr-only">Search products</label>
            <div class="flex gap-2">
                <input type="search" name="q" id="q" placeholder="Search by product, SKU, or CAS number" class="field-input">
                <button type="submit" class="btn-primary whitespace-nowrap">Search</button>
            </div>
        </form>

        @if ($popularCategories->isNotEmpty())
            <h2 class="text-xs font-semibold text-ink-500 uppercase tracking-wider mb-3">Popular categories</h2>
            <div class="flex flex-wrap justify-center gap-2 mb-10">
                @foreach ($popularCategories as $category)
                    <a href="{{ route('category.show', $category) }}" class="text-sm font-medium border border-ink-200 bg-white rounded-full px-3.5 py-1.5 hover:border-brand-400 hover:text-brand-700 transition-colors">{{ $category->name }}</a>
                @endforeach
            </div>
        @endif

        <a href="{{ route('home') }}" class="text-sm font-semibold link-brand">Back to home</a>
    </div>
</x-storefront-layout>
