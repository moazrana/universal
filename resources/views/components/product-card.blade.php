@props(['product'])

<article class="card group flex flex-col overflow-hidden hover:shadow-warm-lg hover:-translate-y-0.5 transition-all duration-150">
    <a href="{{ route('product.show', $product) }}" class="relative block">
        @if ($product->primaryImage)
            <img src="{{ asset('storage/'.$product->primaryImage->path) }}" alt="{{ $product->primaryImage->alt_text }}"
                width="400" height="192" loading="lazy" decoding="async" class="w-full h-48 object-cover bg-ink-50 group-hover:scale-[1.03] transition-transform duration-200">
        @else
            <div class="w-full h-48 bg-ink-100 flex items-center justify-center">
                <svg class="h-10 w-10 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3 15.75A2.25 2.25 0 0 0 5.25 18h13.5A2.25 2.25 0 0 0 21 15.75V6.75A2.25 2.25 0 0 0 18.75 4.5H5.25A2.25 2.25 0 0 0 3 6.75v9Z" /></svg>
            </div>
        @endif

        @if ($product->isOnSale())
            <span class="badge-brand absolute top-2.5 left-2.5 bg-white/95 shadow-sm">Sale</span>
        @endif
    </a>
    <div class="p-4 flex flex-col flex-1">
        @if ($product->brand)
            <p class="text-[11px] font-semibold uppercase tracking-wide text-ink-400">{{ $product->brand->name }}</p>
        @endif
        <a href="{{ route('product.show', $product) }}" class="mt-0.5 font-semibold text-ink-900 hover:text-brand-700 leading-snug">{{ $product->name }}</a>
        @if ($product->unit)
            <p class="text-xs text-ink-500 mt-0.5">{{ $product->unit }}</p>
        @endif

        <div class="mt-2.5 flex items-center gap-2">
            @if ($product->has_variations)
                @php $range = $product->priceRange(); @endphp
                @if ($range['min'] === $range['max'])
                    <span class="font-bold text-ink-900">{{ $product->currency }} {{ number_format((float) $range['min'], 2) }}</span>
                @else
                    <span class="font-bold text-ink-900">From {{ $product->currency }} {{ number_format((float) $range['min'], 2) }}</span>
                @endif
            @elseif ($product->isOnSale())
                <span class="text-ink-400 line-through text-sm">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
                <span class="font-bold text-ink-900">{{ $product->currency }} {{ number_format((float) $product->sale_price, 2) }}</span>
            @else
                <span class="font-bold text-ink-900">{{ $product->currency }} {{ number_format((float) $product->price, 2) }}</span>
            @endif
        </div>

        @if ($product->stock_status === 'in_stock')
            <span class="badge-sage mt-2 w-fit">In stock</span>
        @else
            <span class="badge-neutral mt-2 w-fit">{{ str($product->stock_status)->replace('_', ' ')->ucfirst() }}</span>
        @endif

        <a href="{{ route('product.show', $product) }}" class="mt-auto pt-3.5 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-800">
            View details
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
