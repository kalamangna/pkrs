@extends('layouts.admin')

@section('title', 'Kategori dan QR Code — Panel Admin')
@section('heading', 'Kategori dan QR Code')

@section('content')
    <div class="space-y-6">
        <!-- Kartu QR Portal Utama -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-base font-semibold text-slate-900">QR Code Portal Utama IKAN LELE</h2>
                <p class="text-xs text-slate-600 break-all">Tautan QR: {{ route('ikanlele.qr', ['code' => 'portal']) }} &rarr; membuka {{ route('ikanlele.home') }}</p>
            </div>
            <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2 w-full sm:w-auto">
                <x-button variant="secondary" :href="route('admin.qr.portal', ['format' => 'preview'])" class="w-full sm:w-auto">Lihat QR</x-button>
                <x-button variant="secondary" :href="route('admin.qr.portal', ['format' => 'png'])" class="w-full sm:w-auto">Unduh QR PNG</x-button>
                <x-button variant="primary" :href="route('admin.qr.portal', ['format' => 'svg'])" class="w-full sm:w-auto">Unduh QR SVG</x-button>
            </div>
        </div>

        <!-- Filter & Aksi -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 flex-1 sm:max-w-md">
                <label for="category-search" class="sr-only">Cari nama kategori atau kode QR</label>
                <input id="category-search" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                       placeholder="Cari nama kategori atau kode QR"
                       class="w-full sm:flex-1 min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                <div class="flex items-center gap-2">
                    <x-button variant="secondary" type="submit" class="flex-1 sm:flex-none">Filter</x-button>
                    @if ($search !== '')
                        <x-button variant="ghost" :href="route('admin.categories.index')" class="flex-1 sm:flex-none">Reset</x-button>
                    @endif
                </div>
            </form>

            <x-button variant="primary" :href="route('admin.categories.create')" class="w-full sm:w-auto">Tambah Kategori</x-button>
        </div>

        <!-- Tabel Kategori -->
        @if ($categories->isEmpty())
            @if ($search !== '')
                <x-empty-state :message="'Tidak ada kategori yang cocok dengan \"' . $search . '\"'"
                               actionLabel="Reset Pencarian"
                               :actionHref="route('admin.categories.index')" />
            @else
                <x-empty-state message="Belum ada kategori edukasi yang ditambahkan"
                               actionLabel="Tambah Kategori"
                               :actionHref="route('admin.categories.create')" />
            @endif
        @else
            <!-- Tampilan Mobile Ringkas -->
            <div class="md:hidden space-y-3">
                @foreach ($categories as $category)
                    <article class="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1 min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900">{{ $category->name }}</h3>
                                <p class="text-xs text-slate-500 tabular-nums">
                                    Kode QR: <span class="font-mono text-primary">{{ $category->qr_code }}</span> &middot; {{ $category->materials_count }} materi
                                </p>
                            </div>
                            <x-badge :variant="$category->is_active ? 'success' : 'neutral'">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </x-badge>
                        </div>

                        <div class="grid grid-cols-3 gap-2 pt-1">
                            <a href="{{ route('admin.categories.qr', ['category' => $category, 'format' => 'preview']) }}"
                               @if (! $category->is_active) title="Kategori nonaktif: QR membuka halaman tidak ditemukan (404)" @endif
                               class="min-h-11 inline-flex items-center justify-center px-2 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 text-center">
                                Lihat QR
                            </a>
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="min-h-11 inline-flex items-center justify-center px-2 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50 text-center">
                                Ubah
                            </a>
                            <button type="button"
                                    @click="$dispatch('open-confirm', {
                                        title: {{ \Illuminate\Support\Js::from('Hapus kategori "' . $category->name . '"?') }},
                                        message: 'Kategori yang masih berisi materi tidak dapat dihapus. Pindahkan atau hapus materinya terlebih dahulu.',
                                        actionUrl: '{{ route('admin.categories.destroy', $category) }}',
                                        confirmLabel: 'Hapus Kategori'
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
                                <th class="px-4 py-3">Urutan</th>
                                <th class="px-4 py-3">Nama Kategori</th>
                                <th class="px-4 py-3">Kode QR</th>
                                <th class="px-4 py-3">Materi</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($categories as $category)
                                <tr>
                                    <td class="px-4 py-3 text-slate-500 tabular-nums">{{ $category->sort_order }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $category->name }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-primary">{{ $category->qr_code }}</td>
                                    <td class="px-4 py-3 text-slate-700 tabular-nums">{{ $category->materials_count }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$category->is_active ? 'success' : 'neutral'">
                                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                            <a href="{{ route('admin.categories.qr', ['category' => $category, 'format' => 'preview']) }}"
                                               @if (! $category->is_active) title="Kategori nonaktif: QR membuka halaman tidak ditemukan (404)" @endif
                                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Lihat QR
                                            </a>
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Ubah Kategori
                                            </a>
                                            <button type="button"
                                                    @click="$dispatch('open-confirm', {
                                                        title: {{ \Illuminate\Support\Js::from('Hapus kategori "' . $category->name . '"?') }},
                                                        message: 'Kategori yang masih berisi materi tidak dapat dihapus. Pindahkan atau hapus materinya terlebih dahulu.',
                                                        actionUrl: '{{ route('admin.categories.destroy', $category) }}',
                                                        confirmLabel: 'Hapus Kategori'
                                                    })"
                                                    class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                                Hapus Kategori
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
