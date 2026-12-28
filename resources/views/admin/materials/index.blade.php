@extends('layouts.admin')

@section('title', 'Materi Edukasi — Panel Admin')
@section('heading', 'Materi Edukasi')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form action="{{ route('admin.materials.index') }}" method="GET"
                  class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap items-center gap-3 flex-1">
                <label for="material-search" class="sr-only">Cari judul materi</label>
                <input id="material-search" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                       placeholder="Cari judul materi"
                       class="w-full lg:w-56 lg:flex-1 min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">

                <label for="material-category" class="sr-only">Filter kategori</label>
                <x-select id="material-category" name="category_id" wrapper-class="w-full lg:w-56">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </x-select>

                <label for="material-type" class="sr-only">Filter tipe</label>
                <x-select id="material-type" name="type" wrapper-class="w-full lg:w-36">
                    <option value="">Semua Tipe</option>
                    <option value="leaflet" @selected($type === 'leaflet')>Leaflet</option>
                    <option value="video" @selected($type === 'video')>Video</option>
                </x-select>

                <div class="flex items-center gap-2">
                    <x-button variant="secondary" type="submit" class="flex-1 lg:flex-none">Filter</x-button>
                    @if ($search !== '' || $type !== '' || $categoryId !== '')
                        <x-button variant="ghost" :href="route('admin.materials.index')" class="flex-1 lg:flex-none">Reset</x-button>
                    @endif
                </div>
            </form>

            <x-button variant="primary" :href="route('admin.materials.create')" class="w-full lg:w-auto">Tambah Materi</x-button>
        </div>

        @if ($materials->isEmpty())
            @if ($search !== '' || $categoryId !== '' || $type !== '')
                <x-empty-state message="Tidak ada materi yang sesuai pencarian atau filter"
                               actionLabel="Reset Filter"
                               :actionHref="route('admin.materials.index')" />
            @else
                <x-empty-state message="Belum ada materi edukasi yang ditambahkan"
                               actionLabel="Tambah Materi"
                               :actionHref="route('admin.materials.create')" />
            @endif
        @else
            <!-- Tampilan Mobile Ringkas -->
            <div class="md:hidden space-y-3">
                @foreach ($materials as $material)
                    <article class="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1 min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900">{{ $material->title }}</h3>
                                <p class="text-xs text-slate-600">{{ $material->category?->name ?? '-' }}</p>
                                <p class="text-xs text-slate-500 tabular-nums">
                                    {{ $material->items_count }} lampiran &middot; {{ number_format($material->clicks_count, 0, ',', '.') }} akses
                                </p>
                            </div>
                            <div class="flex flex-col items-end gap-2 shrink-0">
                                <x-badge :variant="$material->type === 'video' ? 'info' : 'success'">
                                    {{ $material->type === 'video' ? 'Video' : 'Leaflet' }}
                                </x-badge>
                                <form action="{{ route('admin.materials.toggle-status', $material) }}" method="POST"
                                      x-data="{ submitting: false }" @submit="submitting = true">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            x-bind:disabled="submitting"
                                            x-bind:aria-busy="submitting.toString()"
                                            title="{{ $material->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}"
                                            aria-label="{{ ($material->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' materi ' . $material->title }}"
                                            class="min-h-10 inline-flex items-center disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                                        <x-badge :variant="$material->is_active ? 'success' : 'neutral'">
                                            {{ $material->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2 pt-1">
                            <a href="{{ route('ikanlele.show', $material->slug) }}" target="_blank" rel="noopener noreferrer"
                               aria-label="Lihat materi {{ $material->title }} (tab baru)"
                               class="min-h-11 inline-flex items-center justify-center px-2 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 text-center">
                                Lihat
                            </a>
                            <a href="{{ route('admin.materials.edit', $material) }}"
                               aria-label="Ubah materi {{ $material->title }}"
                               class="min-h-11 inline-flex items-center justify-center px-2 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 text-center">
                                Ubah
                            </a>
                            <button type="button"
                                    aria-label="Hapus materi {{ $material->title }}"
                                    @click="$dispatch('open-confirm', {
                                        title: {{ \Illuminate\Support\Js::from('Hapus materi "' . $material->title . '"?') }},
                                        message: 'Seluruh lampiran dan riwayat akses materi akan dihapus permanen.',
                                        actionUrl: '{{ route('admin.materials.destroy', $material) }}',
                                        confirmLabel: 'Hapus Materi'
                                    })"
                                    class="min-h-11 inline-flex items-center justify-center px-2 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                Hapus
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Tabel Tablet & Desktop -->
            <div class="hidden md:block bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 text-xs font-semibold">
                            <tr>
                                <th class="px-4 py-3">Judul Materi</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Tipe</th>
                                <th class="px-4 py-3">Lampiran</th>
                                <th class="px-4 py-3">Akses</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($materials as $material)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $material->title }}</td>
                                    <td class="px-4 py-3 text-slate-600">{{ $material->category?->name ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$material->type === 'video' ? 'info' : 'success'">
                                            {{ $material->type === 'video' ? 'Video' : 'Leaflet' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 tabular-nums">{{ $material->items_count }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900 tabular-nums">{{ number_format($material->clicks_count, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('admin.materials.toggle-status', $material) }}" method="POST"
                                              x-data="{ submitting: false }" @submit="submitting = true">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    x-bind:disabled="submitting"
                                                    x-bind:aria-busy="submitting.toString()"
                                                    title="{{ $material->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}"
                                                    aria-label="{{ ($material->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' materi ' . $material->title }}"
                                                    class="min-h-10 inline-flex items-center disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                                                <x-badge :variant="$material->is_active ? 'success' : 'neutral'">
                                                    {{ $material->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </x-badge>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                            <a href="{{ route('ikanlele.show', $material->slug) }}" target="_blank" rel="noopener noreferrer"
                                               aria-label="Lihat materi {{ $material->title }} (tab baru)"
                                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Lihat Materi
                                            </a>
                                            <a href="{{ route('admin.materials.edit', $material) }}"
                                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Ubah Materi
                                            </a>
                                            <button type="button"
                                                    @click="$dispatch('open-confirm', {
                                                        title: {{ \Illuminate\Support\Js::from('Hapus materi "' . $material->title . '"?') }},
                                                        message: 'Seluruh lampiran dan riwayat akses materi akan dihapus permanen.',
                                                        actionUrl: '{{ route('admin.materials.destroy', $material) }}',
                                                        confirmLabel: 'Hapus Materi'
                                                    })"
                                                    class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                                Hapus Materi
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $materials->links() }}</div>
        @endif
    </div>
@endsection
