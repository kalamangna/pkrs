@props([
    'variant' => 'info',
    'message' => '',
])

@php
    $variants = [
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
        'danger' => 'bg-red-50 border-red-200 text-red-900',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
        'info' => 'bg-sky-50 border-sky-200 text-sky-900',
    ];
    $style = $variants[$variant] ?? $variants['info'];
@endphp

@if ($message !== '' || trim($slot) !== '')
    <div x-data="{ open: true }" x-show="open" x-transition
         class="rounded-xl border px-4 py-3 text-sm font-medium flex items-center justify-between gap-3 {{ $style }}"
         role="alert">
        <div>{{ $message !== '' ? $message : $slot }}</div>
        <button type="button" @click="open = false"
                aria-label="Tutup notifikasi"
                class="shrink-0 h-10 w-10 inline-flex items-center justify-center rounded-lg hover:bg-black/5 focus:outline-none focus:ring-2 focus:ring-slate-500 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif
