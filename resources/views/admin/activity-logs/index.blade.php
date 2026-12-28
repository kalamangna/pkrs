@extends('layouts.admin')

@section('title', 'Log Aktivitas — Panel Admin')
@section('heading', 'Log Aktivitas')

@section('content')
    <div class="space-y-6">
        <form action="{{ route('admin.activity-logs.index') }}" method="GET"
              class="bg-white border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="lg:col-span-2">
                <label for="log-q" class="sr-only">Cari aktivitas</label>
                <input id="log-q" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                       placeholder="Nama petugas atau keterangan aktivitas"
                       class="w-full min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div>
                <label for="log-type" class="sr-only">Objek aktivitas</label>
                <x-select id="log-type" name="target_type">
                    <option value="">Semua Objek</option>
                    @foreach ($targetTypes as $typeOption)
                        <option value="{{ $typeOption }}" @selected($targetType === $typeOption)>
                            {{ $typeOption }}
                        </option>
                    @endforeach
                </x-select>
            </div>

            <div class="flex items-center gap-2">
                <x-button variant="primary" type="submit" class="flex-1">Filter</x-button>
                @if ($search !== '' || $targetType !== '')
                    <x-button variant="secondary" :href="route('admin.activity-logs.index')" class="flex-1 sm:flex-none">Reset</x-button>
                @endif
            </div>
        </form>

        @if ($logs->isEmpty())
            @if ($search !== '' || $targetType !== '')
                <x-empty-state message="Tidak ada catatan aktivitas yang sesuai filter"
                               actionLabel="Reset Filter"
                               :actionHref="route('admin.activity-logs.index')" />
            @else
                <x-empty-state message="Belum ada catatan aktivitas admin" />
            @endif
        @else
            <!-- Tampilan Mobile Ringkas -->
            <div class="md:hidden space-y-3">
                @foreach ($logs as $log)
                    @php
                        $badgeVariant = match ($log->action) {
                            'created', 'login' => 'success',
                            'deleted' => 'danger',
                            'toggled', 'logout' => 'warning',
                            default => 'info',
                        };
                    @endphp
                    <article class="bg-white border border-slate-200 rounded-2xl p-4 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <p class="text-sm font-semibold text-slate-900 min-w-0 truncate">{{ $log->actor_name }}</p>
                            <x-badge :variant="$badgeVariant" class="shrink-0">{{ $log->target_type }}</x-badge>
                        </div>
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $log->description }}</p>
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 text-xs text-slate-500 tabular-nums">
                            <span>{{ $log->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            <span>{{ $log->ip_address ?: '-' }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Tabel Tablet & Desktop -->
            <div class="hidden md:block bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Petugas</th>
                                <th class="px-5 py-3">Objek</th>
                                <th class="px-5 py-3">Keterangan</th>
                                <th class="px-5 py-3">Alamat IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($logs as $log)
                                @php
                                    $badgeVariant = match ($log->action) {
                                        'created', 'login' => 'success',
                                        'deleted' => 'danger',
                                        'toggled', 'logout' => 'warning',
                                        default => 'info',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap tabular-nums">
                                        {{ $log->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="px-5 py-3 font-semibold text-slate-900 whitespace-nowrap">
                                        {{ $log->actor_name }}
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <x-badge :variant="$badgeVariant">{{ $log->target_type }}</x-badge>
                                    </td>
                                    <td class="px-5 py-3 text-slate-700">
                                        {{ $log->description }}
                                    </td>
                                    <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap tabular-nums">
                                        {{ $log->ip_address ?: '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
