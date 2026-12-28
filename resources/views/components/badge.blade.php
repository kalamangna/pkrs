@props([
    'variant' => 'neutral',
])

@php
    $variants = [
        'success' => 'bg-success-bg text-success-text border-success-border',
        'danger' => 'bg-danger-bg text-danger-text border-danger-border',
        'warning' => 'bg-warning-bg text-warning-text border-warning-border',
        'info' => 'bg-info-bg text-info-text border-info-border',
        'neutral' => 'bg-slate-100 text-slate-700 border-border',
    ];

    $classes = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border ' . ($variants[$variant] ?? $variants['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
