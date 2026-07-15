@extends('layouts.app')

@section('title', 'Data Absensi - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between animate-fade-in-up opacity-0 delay-1">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Absensi</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola dan pantau kehadiran siswa</p>
        </div>
        <a href="{{ route('absensi.create', ['tanggal' => $tanggal]) }}"
            class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-5 py-2.5 text-[13px] font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            Input Absensi
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-700 animate-fade-in-up opacity-0">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" /><polyline points="22 4 12 14.01 9 11.01" /></svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700 animate-fade-in-up opacity-0">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><circle cx="12" cy="12" r="10" /><line x1="15" x2="9" y1="9" y2="15" /><line x1="9" x2="15" y1="9" y2="15" /></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistics Cards --}}
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5 animate-fade-in-up opacity-0 delay-2">
        <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-600"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900">{{ $stats['total'] }}</div>
                <div class="text-xs text-slate-500">Total Absensi</div>
            </div>
        </div>

        <div class="rounded-xl border border-green-100 bg-green-50 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-green-900">{{ $stats['hadir'] }}</div>
                <div class="text-xs text-green-700 font-medium">Hadir</div>
            </div>
        </div>

        <div class="rounded-xl border border-blue-100 bg-blue-50 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-blue-900">{{ $stats['izin'] }}</div>
                <div class="text-xs text-blue-700 font-medium">Izin</div>
            </div>
        </div>

        <div class="rounded-xl border border-yellow-100 bg-yellow-50 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-100">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-600"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-yellow-900">{{ $stats['sakit'] }}</div>
                <div class="text-xs text-yellow-700 font-medium">Sakit</div>
            </div>
        </div>

        <div class="rounded-xl border border-red-100 bg-red-50 p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-red-100">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-600"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-red-900">{{ $stats['alpa'] }}</div>
                <div class="text-xs text-red-700 font-medium">Alpa</div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mb-5 rounded-xl border border-slate-100 bg-white p-5 shadow-sm animate-fade-in-up opacity-0 delay-3">
        <form action="{{ route('absensi.index') }}" method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-700">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                    class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
            </div>
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-700">Kelas</label>
                <select name="kelas_id" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $kelas)
                        <option value="{{ $kelas->id }}" {{ $kelasId == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-700">Status</label>
                <select name="status" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    <option value="">Semua Status</option>
                    <option value="hadir" {{ $status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="izin" {{ $status == 'izin' ? 'selected' : '' }}>Izin</option>
                    <option value="sakit" {{ $status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="alpa" {{ $status == 'alpa' ? 'selected' : '' }}>Alpa</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 inline-flex items-center justify-center gap-2 rounded-lg bg-skola px-4 py-2 text-sm font-semibold text-white transition hover:bg-skola-dark">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    Filter
                </button>
                @if(request()->hasAny(['kelas_id', 'status']) || $tanggal != now()->format('Y-m-d'))
                    <a href="{{ route('absensi.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="rounded-xl border border-slate-100 bg-white shadow-sm animate-fade-in-up opacity-0 delay-4">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left">
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">#</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Siswa</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Kelas</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Keterangan</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($absensiList as $absensi)
                        <tr class="transition-colors duration-150 hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-400">
                                {{ ($absensiList->currentPage() - 1) * $absensiList->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-600">
                                        {{ strtoupper(substr($absensi->siswa->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800">{{ $absensi->siswa->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $absensi->siswa->nis }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-600">
                                    {{ $absensi->kelas->nama }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                {{ $absensi->tanggal->format('d M Y') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $absensi->status_badge_class }}">
                                    {{ $absensi->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-slate-600">
                                {{ $absensi->keterangan ?? '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-sm text-slate-600">
                                {{ $absensi->recordedBy ? $absensi->recordedBy->name : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                        </svg>
                                    </div>
                                    <div class="text-sm font-medium text-slate-500">Tidak ada data absensi</div>
                                    <div class="text-xs text-slate-400">Belum ada absensi untuk tanggal dan filter yang dipilih</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($absensiList->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
                    <div class="text-xs text-slate-400">
                        Menampilkan <span class="font-semibold text-slate-600">{{ $absensiList->firstItem() }}</span>
                        &ndash; <span class="font-semibold text-slate-600">{{ $absensiList->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-600">{{ $absensiList->total() }}</span> data
                    </div>
                    <div class="flex items-center gap-1">
                        {{ $absensiList->appends(request()->except('page'))->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
