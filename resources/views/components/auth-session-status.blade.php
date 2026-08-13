@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-sage-700']) }}>
        {{ $status }}
    </div>
@endif
