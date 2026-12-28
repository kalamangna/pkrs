@props([
    'hasError' => false,
    'wrapperClass' => '',
])

<div class="relative {{ $wrapperClass }}">
    <select {{ $attributes->merge([
        'class' => 'w-full min-h-11 appearance-none pl-4 pr-10 py-2 rounded-xl border bg-white text-sm text-slate-900 truncate focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer ' . ($hasError ? 'border-red-500' : 'border-slate-300'),
    ]) }}>
        {{ $slot }}
    </select>
    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </span>
</div>
