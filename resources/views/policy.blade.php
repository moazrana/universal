@php
    $breadcrumbs = [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => $page['heading'], 'url' => route($routeName)],
    ];
@endphp

<x-storefront-layout :title="$page['title']" :meta-description="$page['description']" :canonical="route($routeName)">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <x-breadcrumbs :trail="$breadcrumbs" />

        <span class="section-eyebrow">Policies</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mt-1 mb-2">{{ $page['heading'] }}</h1>
        <p class="text-sm text-ink-500 mb-6">Last updated {{ $lastUpdated }}</p>
        <p class="text-ink-600 leading-relaxed mb-8">{{ $page['intro'] }}</p>

        <div class="space-y-3">
            @foreach ($page['sections'] as $section)
                <section class="card p-5">
                    <h2 class="font-semibold text-ink-900">{{ $section['heading'] }}</h2>
                    @foreach ($section['paragraphs'] ?? [] as $paragraph)
                        <p class="mt-3 text-sm text-ink-600 leading-relaxed">{{ $paragraph }}</p>
                    @endforeach
                    @if (! empty($section['bullets']))
                        <ul class="mt-3 list-disc pl-4 space-y-1.5 text-sm text-ink-600 leading-relaxed">
                            @foreach ($section['bullets'] as $bullet)
                                <li>{{ $bullet }}</li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach
        </div>

        <div class="mt-10 card p-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-ink-600">Questions about this policy?</p>
            <a href="{{ route('home') }}#contact" class="btn-secondary btn-sm">Send us a message</a>
        </div>
    </div>
</x-storefront-layout>
