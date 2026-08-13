@props(['status'])

@php
    $s = strtolower($status ?? '');
    $classes = match (true) {
        in_array($s, ['cancelled', 'failed', 'refunded']) => 'bg-red-50 text-red-700',
        in_array($s, ['pending', 'awaiting_payment', 'on_hold', 'cod_pending', 'unpaid']) => 'badge-amber',
        in_array($s, ['paid', 'completed', 'shipped']) => 'badge-sage',
        in_array($s, ['processing']) => 'badge-brand',
        default => 'badge-neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$classes]) }}>{{ str($status)->replace('_', ' ')->ucfirst() }}</span>
