<x-storefront-layout>
    <div class="bg-gray-50 border-b border-gray-200">
        <div class="mx-auto max-w-7xl px-4 py-16">
            <h1 class="text-3xl font-bold max-w-2xl">Genuine laboratory equipment &amp; chemicals, trusted by Pakistan's institutions since 1986</h1>
            <p class="mt-4 text-gray-600 max-w-2xl">
                Marshal Trading Corporation has served universities, hospitals, research labs, and QC labs across Pakistan
                for over 40 years &mdash; genuine products, MSDS provided on request, nationwide delivery.
            </p>
            <a href="{{ route('shop') }}" class="inline-block mt-6 bg-gray-900 text-white px-5 py-2.5 rounded text-sm">Browse the catalog</a>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-6">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center text-sm text-gray-600">
            <div class="border border-gray-200 rounded p-4">
                <p class="text-xl font-bold text-gray-900">40+</p>
                <p>Years serving Pakistan's labs</p>
            </div>
            <div class="border border-gray-200 rounded p-4">
                <p class="text-xl font-bold text-gray-900">Genuine</p>
                <p>Products, sourced directly</p>
            </div>
            <div class="border border-gray-200 rounded p-4">
                <p class="text-xl font-bold text-gray-900">MSDS</p>
                <p>Provided on request</p>
            </div>
            <div class="border border-gray-200 rounded p-4">
                <p class="text-xl font-bold text-gray-900">Nationwide</p>
                <p>Delivery across Pakistan</p>
            </div>
        </div>
    </div>

    @if ($categories->isNotEmpty())
        <div class="mx-auto max-w-7xl px-4 py-10">
            <h2 class="text-lg font-semibold mb-4">Shop by category</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($categories as $category)
                    <a href="{{ route('category.show', $category) }}" class="border border-gray-200 rounded p-4 text-center hover:border-gray-400">
                        <span class="text-sm font-medium">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if ($featured->isNotEmpty())
        <div class="mx-auto max-w-7xl px-4 py-10">
            <h2 class="text-lg font-semibold mb-4">Featured products</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featured as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    @endif

    <div class="mx-auto max-w-7xl px-4 py-10 border-t border-gray-200">
        <h2 class="text-lg font-semibold mb-3">Why Marshal Trading Corporation</h2>
        <p class="text-gray-600 max-w-3xl">
            For over 40 years, Marshal Trading Corporation has supplied laboratory equipment and chemicals to
            universities, hospitals, research institutions, and QC labs across Pakistan. That longevity means genuine,
            correctly stored, correctly documented products &mdash; with MSDS available on request for every chemical we
            carry, and nationwide delivery backed by a company institutions have trusted for decades.
        </p>
    </div>
</x-storefront-layout>
