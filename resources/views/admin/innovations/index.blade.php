@extends('layouts.admin')

@section('title', 'Inovasi PKRS — Panel Admin')
@section('heading', 'Inovasi PKRS')

@section('content')
    <div class="space-y-6">
        @if (auth()->user()->isSuperAdmin())
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <form action="{{ route('admin.innovations.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 flex-1 sm:max-w-md">
                    <label for="innovation-search" class="sr-only">Cari nama inovasi</label>
                    <input id="innovation-search" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                           placeholder="Cari nama inovasi"
                           class="w-full sm:flex-1 min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                    <div class="flex items-center gap-2">
                        <x-button variant="secondary" type="submit" class="flex-1 sm:flex-none">Filter</x-button>
                        @if ($search !== '')
                            <x-button variant="ghost" :href="route('admin.innovations.index')" class="flex-1 sm:flex-none">Reset</x-button>
                        @endif
                    </div>
                </form>

                <x-button variant="primary" :href="route('admin.innovations.create')" class="w-full sm:w-auto">Tambah Inovasi</x-button>
            </div>
        @endif

        @if ($innovations->isEmpty())
            @if ($search !== '')
                <x-empty-state :message="'Tidak ada inovasi yang cocok dengan \"' . $search . '\"'"
                               actionLabel="Reset Pencarian"
                               :actionHref="route('admin.innovations.index')" />
            @else
                <x-empty-state message="Belum ada inovasi PKRS yang ditambahkan"
                               actionLabel="Tambah Inovasi"
                               :actionHref="route('admin.innovations.create')" />
            @endif
        @else
            <!-- Tampilan Mobile Ringkas -->
            <div class="md:hidden space-y-3">
                @foreach ($innovations as $innovation)
                    <article class="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1 min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900">{{ $innovation->title }}</h3>
                                <p class="text-xs text-slate-500 break-all">{{ $innovation->target_url }}</p>
                            </div>
                            <form action="{{ route('admin.innovations.toggle-status', $innovation) }}" method="POST"
                                  x-data="{ submitting: false }" @submit="submitting = true">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        x-bind:disabled="submitting"
                                        x-bind:aria-busy="submitting.toString()"
                                        title="{{ $innovation->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}"
                                        aria-label="{{ ($innovation->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' inovasi ' . $innovation->title }}"
                                        class="min-h-10 inline-flex items-center disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                                    <x-badge :variant="$innovation->is_active ? 'success' : 'neutral'">
                                        {{ $innovation->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </button>
                            </form>
                        </div>

                        <div class="grid {{ auth()->user()->isSuperAdmin() ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 pt-1">
                            <a href="{{ route('admin.innovations.edit', $innovation) }}"
                               class="min-h-11 inline-flex items-center justify-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Ubah Inovasi
                            </a>
                            @if (auth()->user()->isSuperAdmin())
                                <button type="button"
                                        @click="$dispatch('open-confirm', {
                                            title: {{ \Illuminate\Support\Js::from('Hapus inovasi "' . $innovation->title . '"?') }},
                                            message: 'Kartu inovasi akan dihapus permanen dari halaman depan Portal PKRS.',
                                            actionUrl: '{{ route('admin.innovations.destroy', $innovation) }}',
                                            confirmLabel: 'Hapus Inovasi'
                                        })"
                                        class="min-h-11 inline-flex items-center justify-center px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                    Hapus Inovasi
                                </button>
                            @endif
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
                                <th class="px-4 py-3">Nama Inovasi</th>
                                <th class="px-4 py-3">Tujuan</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($innovations as $innovation)
                                <tr>
                                    <td class="px-4 py-3 text-slate-500 tabular-nums">{{ $innovation->sort_order }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $innovation->title }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-primary">{{ $innovation->target_url }}</td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('admin.innovations.toggle-status', $innovation) }}" method="POST"
                                              x-data="{ submitting: false }" @submit="submitting = true">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    x-bind:disabled="submitting"
                                                    x-bind:aria-busy="submitting.toString()"
                                                    title="{{ $innovation->is_active ? 'Klik untuk menonaktifkan' : 'Klik untuk mengaktifkan' }}"
                                                    aria-label="{{ ($innovation->is_active ? 'Nonaktifkan' : 'Aktifkan') . ' inovasi ' . $innovation->title }}"
                                                    class="min-h-10 inline-flex items-center disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                                                <x-badge :variant="$innovation->is_active ? 'success' : 'neutral'">
                                                    {{ $innovation->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </x-badge>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                            <a href="{{ route('admin.innovations.edit', $innovation) }}"
                                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Ubah Inovasi
                                            </a>
                                            @if (auth()->user()->isSuperAdmin())
                                                <button type="button"
                                                        @click="$dispatch('open-confirm', {
                                                            title: {{ \Illuminate\Support\Js::from('Hapus inovasi "' . $innovation->title . '"?') }},
                                                            message: 'Kartu inovasi akan dihapus permanen dari halaman depan Portal PKRS.',
                                                            actionUrl: '{{ route('admin.innovations.destroy', $innovation) }}',
                                                            confirmLabel: 'Hapus Inovasi'
                                                        })"
                                                        class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                                    Hapus Inovasi
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>{{ $innovations->links() }}</div>
        @endif
    </div>
@endsection
