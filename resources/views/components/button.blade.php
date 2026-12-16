@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $base = 'inline-flex items-center justify-center text-center gap-2 min-h-11 px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer';

    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-dark focus:ring-primary',
        'accent' => 'bg-accent text-primary-dark hover:bg-accent-dark hover:text-white focus:ring-accent-dark',
        'secondary' => 'bg-white text-slate-800 border border-slate-300 hover:bg-slate-50 focus:ring-slate-400',
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-600',
        'ghost' => 'text-slate-700 hover:bg-slate-100 focus:ring-slate-400',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
