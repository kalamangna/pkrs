@props([
    'variant' => 'info',
    'message' => '',
])

@php
    $variants = [
        'success' => 'bg-success-bg border-success-border text-success-text',
        'danger' => 'bg-danger-bg border-danger-border text-danger-text',
        'warning' => 'bg-warning-bg border-warning-border text-warning-text',
        'info' => 'bg-info-bg border-info-border text-info-text',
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
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
@endif
