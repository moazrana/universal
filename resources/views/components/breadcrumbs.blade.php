@props(['trail'])

<nav aria-label="Breadcrumb" class="text-sm text-gray-500 mb-6">
    <ol class="flex flex-wrap items-center gap-1">
        @foreach ($trail as $i => $crumb)
            <li class="flex items-center gap-1">
                @if ($i > 0)
                    <span aria-hidden="true">/</span>
                @endif
                @if ($i === count($trail) - 1)
                    <span class="text-gray-700" aria-current="page">{{ $crumb['name'] }}</span>
                @else
                    <a href="{{ $crumb['url'] }}" class="hover:underline">{{ $crumb['name'] }}</a>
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
