@props(['trail'])

<nav aria-label="Breadcrumb" class="text-sm text-ink-500 mb-6">
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach ($trail as $i => $crumb)
            <li class="flex items-center gap-1.5">
                @if ($i > 0)
                    <svg class="h-3.5 w-3.5 text-ink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                @endif
                @if ($i === count($trail) - 1)
                    <span class="text-ink-700 font-medium" aria-current="page">{{ $crumb['name'] }}</span>
                @else
                    <a href="{{ $crumb['url'] }}" class="hover:text-brand-700">{{ $crumb['name'] }}</a>
                @endif
            </li>
        @endforeach
    </ol>
</nav>

<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => collect($trail)->values()->map(fn ($crumb, $i) => [
        '@type' => 'ListItem',
        'position' => $i + 1,
        'name' => $crumb['name'],
        'item' => $crumb['url'],
    ])->all(),
], JSON_UNESCAPED_SLASHES) !!}
</script>
