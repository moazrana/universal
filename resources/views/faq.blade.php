@php
    $pageTitle = 'Frequently Asked Questions | '.config('app.name');
    $pageDescription = 'Answers to common questions about chemical purity grades, CAS numbers, choosing an analytical balance, MSDS/SDS, nationwide shipping, and payment methods.';

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $faq['answer'],
            ],
        ])->all(),
    ];

    $breadcrumbs = [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'FAQ', 'url' => route('faq')],
    ];
@endphp

<x-storefront-layout :title="$pageTitle" :meta-description="$pageDescription">
    <div class="mx-auto max-w-3xl px-4 py-8">
        <x-breadcrumbs :trail="$breadcrumbs" />

        <span class="section-eyebrow">Support</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-ink-900 mt-1 mb-2">Frequently Asked Questions</h1>
        <p class="text-ink-600 mb-8">Common questions from labs, institutions, and researchers ordering equipment and chemicals.</p>

        <div class="space-y-3">
            @foreach ($faqs as $faq)
                <details class="group card p-5 open:ring-brand-200">
                    <summary class="flex items-center justify-between gap-4 cursor-pointer font-semibold text-ink-900 list-none">
                        {{ $faq['question'] }}
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-ink-100 text-ink-500 group-open:bg-brand-100 group-open:text-brand-700 group-open:rotate-45 transition-all">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        </span>
                    </summary>
                    <p class="mt-3 text-sm text-ink-600 leading-relaxed">{{ $faq['answer'] }}</p>
                </details>
            @endforeach
        </div>

        <div class="mt-10 card p-5 flex flex-wrap items-center justify-between gap-3">
            <p class="text-sm text-ink-600">Can't find what you're looking for?</p>
            <a href="mailto:info@marshaltrading.test" class="btn-secondary btn-sm">Email us</a>
        </div>
    </div>

    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES) !!}</script>
</x-storefront-layout>
