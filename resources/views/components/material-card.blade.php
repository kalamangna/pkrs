@props(['material'])

<article class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col justify-between gap-4 hover:border-primary/40 active:border-primary/60 transition-colors min-w-0">
    <div class="space-y-3">
        <div class="flex items-center justify-between gap-2">
            <x-badge :variant="$material->type === 'video' ? 'info' : 'success'">
                {{ $material->type === 'video' ? 'Video' : 'Leaflet' }}
            </x-badge>
            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-500">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span class="tabular-nums">{{ number_format($material->clicks_count ?? 0, 0, ',', '.') }} {{ $material->type === 'video' ? 'kali ditonton' : 'kali dibaca' }}</span>
            </span>
        </div>

        <h3 class="text-base font-semibold text-slate-900 leading-snug line-clamp-2 break-words">
            {{ $material->title }}
        </h3>

        @if ($material->category)
            <p class="text-xs font-medium text-primary">
                {{ $material->category->name }}
            </p>
        @endif

        @if ($material->description)
            <p class="text-sm text-slate-600 line-clamp-2">
                {{ $material->description }}
            </p>
        @endif
    </div>

    <div class="pt-2">
        <x-button variant="primary" :href="route('ikanlele.show', $material->slug)"
                  :aria-label="($material->type === 'video' ? 'Tonton video ' : 'Baca materi ') . $material->title"
                  class="w-full">
            {{ $material->type === 'video' ? 'Tonton Video' : 'Baca Materi' }}
        </x-button>
    </div>
</article>
