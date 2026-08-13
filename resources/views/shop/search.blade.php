<x-storefront-layout :title="'Search results for \''.$term.'\' | '.config('app.name')" robots="noindex, follow">
    <div class="mx-auto max-w-7xl px-4 py-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mb-6">Search results for &ldquo;{{ $term }}&rdquo;</h1>

        @if ($term === '')
            <div class="card p-10 text-center text-ink-500">Enter a product name, SKU, or CAS number above to search.</div>
        @elseif ($products->isEmpty())
            <div class="card p-10 text-center">
                <svg class="mx-auto h-10 w-10 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                <p class="mt-3 text-ink-500">No products matched &ldquo;{{ $term }}&rdquo;.</p>
                <p class="mt-2 text-sm text-ink-500">Try browsing our <a href="{{ route('shop') }}" class="link-brand">full catalog</a>, or search by exact SKU or CAS number.</p>
            </div>
        @else
            <p class="text-sm text-ink-500 mb-4">{{ $products->total() }} results</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </div>
</x-storefront-layout>
