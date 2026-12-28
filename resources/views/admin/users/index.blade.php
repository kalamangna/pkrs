@extends('layouts.admin')

@section('title', 'Akun Petugas — Panel Admin')
@section('heading', 'Akun Petugas')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-2 flex-1 sm:max-w-md">
                <label for="user-search" class="sr-only">Cari nama atau username</label>
                <input id="user-search" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                       placeholder="Cari nama atau username"
                       class="w-full sm:flex-1 min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary">
                <div class="flex items-center gap-2">
                    <x-button variant="secondary" type="submit" class="flex-1 sm:flex-none">Filter</x-button>
                    @if ($search !== '')
                        <x-button variant="ghost" :href="route('admin.users.index')" class="flex-1 sm:flex-none">Reset</x-button>
                    @endif
                </div>
            </form>

            <x-button variant="primary" :href="route('admin.users.create')" class="w-full sm:w-auto">Tambah Akun</x-button>
        </div>

        @if ($users->isEmpty())
            @if ($search !== '')
                <x-empty-state :message="'Tidak ada akun yang cocok dengan \"' . $search . '\"'"
                               actionLabel="Reset Pencarian"
                               :actionHref="route('admin.users.index')" />
            @else
                <x-empty-state message="Belum ada akun petugas yang ditambahkan"
                               actionLabel="Tambah Akun"
                               :actionHref="route('admin.users.create')" />
            @endif
        @else
            <!-- Tampilan Mobile Ringkas -->
            <div class="md:hidden space-y-3">
                @foreach ($users as $account)
                    <article class="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-1 min-w-0">
                                <h3 class="text-sm font-semibold text-slate-900">{{ $account->name }}</h3>
                                <p class="text-xs text-slate-600 font-mono">{{ $account->username }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ $account->isSuperAdmin() ? 'Semua Inovasi' : ($account->innovation?->title ?? 'Belum terhubung') }}
                                </p>
                            </div>
                            <x-badge :variant="$account->isSuperAdmin() ? 'info' : 'success'">
                                {{ $account->isSuperAdmin() ? 'Super Admin' : 'Admin Inovasi' }}
                            </x-badge>
                        </div>

                        <div class="grid {{ auth()->id() !== $account->id ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 pt-1">
                            <a href="{{ route('admin.users.edit', $account) }}"
                               class="min-h-11 inline-flex items-center justify-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Ubah Akun
                            </a>
                            @if (auth()->id() !== $account->id)
                                <button type="button"
                                        @click="$dispatch('open-confirm', {
                                            title: {{ \Illuminate\Support\Js::from('Hapus akun "' . $account->name . '"?') }},
                                            message: 'Petugas tidak bisa login lagi dengan akun ini. Tindakan ini permanen.',
                                            actionUrl: '{{ route('admin.users.destroy', $account) }}',
                                            confirmLabel: 'Hapus Akun'
                                        })"
                                        class="min-h-11 inline-flex items-center justify-center px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                    Hapus Akun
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
                                <th class="px-4 py-3">Nama Petugas</th>
                                <th class="px-4 py-3">Username</th>
                                <th class="px-4 py-3">Peran</th>
                                <th class="px-4 py-3">Inovasi Dikelola</th>
                                <th class="px-4 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($users as $account)
                                <tr>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $account->name }}</td>
                                    <td class="px-4 py-3 font-mono text-xs text-primary">{{ $account->username }}</td>
                                    <td class="px-4 py-3">
                                        <x-badge :variant="$account->isSuperAdmin() ? 'info' : 'success'">
                                            {{ $account->isSuperAdmin() ? 'Super Admin' : 'Admin Inovasi' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700">
                                        {{ $account->isSuperAdmin() ? 'Semua Inovasi' : ($account->innovation?->title ?? '-') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                            <a href="{{ route('admin.users.edit', $account) }}"
                                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Ubah Akun
                                            </a>
                                            @if (auth()->id() !== $account->id)
                                                <button type="button"
                                                        @click="$dispatch('open-confirm', {
                                                            title: {{ \Illuminate\Support\Js::from('Hapus akun "' . $account->name . '"?') }},
                                                            message: 'Petugas tidak bisa login lagi dengan akun ini. Tindakan ini permanen.',
                                                            actionUrl: '{{ route('admin.users.destroy', $account) }}',
                                                            confirmLabel: 'Hapus Akun'
                                                        })"
                                                        class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                                                    Hapus Akun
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

            <div>{{ $users->links() }}</div>
        @endif
    </div>
@endsection
