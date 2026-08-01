@props(['product'])

<article class="border border-gray-200 rounded flex flex-col">
    <a href="{{ route('product.show', $product) }}" class="block">
        @if ($product->primaryImage)
            <img src="{{ asset('storage/'.$product->primaryImage->path) }}" alt="{{ $product->primaryImage->alt_text }}" loading="lazy" class="w-full h-48 object-cover">
        @else
            <div class="w-full h-48 bg-gray-100"></div>
        @endif
    </a>
    <div class="p-4 flex flex-col flex-1">
        <a href="{{ route('product.show', $product) }}" class="font-medium text-gray-900 hover:underline">{{ $product->name }}</a>
        @if ($product->unit)
            <p class="text-xs text-gray-500 mt-0.5">{{ $product->unit }}</p>
        @endif

        <div class="mt-2 flex items-center gap-2">
            @if ($product->isOnSale())
                <span class="text-gray-400 line-through text-sm">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                <span class="font-semibold">{{ $product->currency }} {{ number_format((float) $product->sale_price, 2) }}</span>
            @else
                <span class="font-semibold">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
            @endif
        </div>

        <p class="text-xs mt-1 {{ $product->stock_status === 'in_stock' ? 'text-green-700' : 'text-gray-500' }}">
            {{ str($product->stock_status)->replace('_', ' ')->ucfirst() }}
        </p>

        <a href="{{ route('product.show', $product) }}" class="mt-auto pt-3 inline-block text-sm text-blue-600 hover:underline">View details</a>
    </div>
</article>
