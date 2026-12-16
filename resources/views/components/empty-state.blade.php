@props([
    'message' => 'Belum ada data tersedia.',
    'actionLabel' => null,
    'actionHref' => null,
])

<div class="bg-white border border-slate-200 rounded-2xl p-8 text-center">
    <p class="text-slate-600 text-sm sm:text-base font-medium">{{ $message }}</p>
    @if ($actionLabel && $actionHref)
        <div class="mt-4">
            <x-button variant="primary" :href="$actionHref">{{ $actionLabel }}</x-button>
        </div>
    @endif
</div>
