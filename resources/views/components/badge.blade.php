@props([
    'variant' => 'neutral',
])

@php
    $variants = [
        'success' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'danger' => 'bg-red-100 text-red-800 border-red-200',
        'warning' => 'bg-amber-100 text-amber-800 border-amber-200',
        'info' => 'bg-sky-100 text-sky-800 border-sky-200',
        'neutral' => 'bg-slate-100 text-slate-700 border-slate-200',
    ];

    $classes = 'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border ' . ($variants[$variant] ?? $variants['neutral']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
