<x-storefront-layout :title="'Search results for \''.$term.'\' | '.config('app.name')" robots="noindex, follow">
    <div class="mx-auto max-w-7xl px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Search results for &ldquo;{{ $term }}&rdquo;</h1>

        @if ($term === '')
            <p class="text-gray-500">Enter a product name, SKU, or CAS number above to search.</p>
        @elseif ($products->isEmpty())
            <p class="text-gray-500 mb-6">No products matched &ldquo;{{ $term }}&rdquo;.</p>
            <p class="text-sm text-gray-500">Try browsing our <a href="{{ route('shop') }}" class="text-blue-600 hover:underline">full catalog</a>, or search by exact SKU or CAS number.</p>
        @else
            <p class="text-sm text-gray-500 mb-4">{{ $products->total() }} results</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($products as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @endif
    </div>
</x-storefront-layout>
