@extends('layouts.app')

@section('title', 'Rekap Absensi - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between animate-fade-in-up opacity-0 delay-1">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Rekap Absensi</h1>
            @if($siswa)
                <p class="mt-1 text-sm text-slate-500">{{ $siswa->name }} - {{ $siswa->nis }}</p>
            @else
                <p class="mt-1 text-sm text-slate-500">Lihat rekap kehadiran siswa</p>
            @endif
        </div>
    </div>

    {{-- Filters --}}
    @if(!auth()->user()->isSiswa())
    <div class="mb-5 rounded-xl border border-slate-100 bg-white p-5 shadow-sm animate-fade-in-up opacity-0 delay-2">
        <form action="{{ route('absensi.rekap') }}" method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-700">Siswa</label>
                <select name="siswa_id" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    <option value="">Pilih Siswa</option>
                    @foreach($siswaList as $siswaOption)
                        <option value="{{ $siswaOption->id }}" {{ $siswa && $siswa->id == $siswaOption->id ? 'selected' : '' }}>
                            {{ $siswaOption->name }} ({{ $siswaOption->kelas->nama ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-700">Bulan</label>
                <select name="bulan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $bulan == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div>
                <label class="mb-2 block text-xs font-semibold text-slate-700">Tahun</label>
                <select name="tahun" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-skola px-4 py-2 text-sm font-semibold text-white transition hover:bg-skola-dark">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    Tampilkan
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="mb-5 rounded-xl border border-slate-100 bg-white p-5 shadow-sm animate-fade-in-up opacity-0 delay-2">
        <form action="{{ route('absensi.rekap') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <label class="mb-2 block text-xs font-semibold text-slate-700">Bulan</label>
                <select name="bulan" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}" {{ $bulan == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->isoFormat('MMMM') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="flex-1">
                <label class="mb-2 block text-xs font-semibold text-slate-700">Tahun</label>
                <select name="tahun" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-skola px-4 py-2 text-sm font-semibold text-white transition hover:bg-skola-dark">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    Tampilkan
                </button>
            </div>
        </form>
    </div>
    @endif

    @if($siswa && isset($stats))
        {{-- Statistics Cards --}}
        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6 animate-fade-in-up opacity-0 delay-3">
            <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-600"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-bold text-slate-900">{{ $stats['total'] }}</div>
                    <div class="text-xs text-slate-500">Total Hari</div>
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

            <div class="rounded-xl border border-purple-100 bg-purple-50 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-600"><path d="M18 20V10"/><path d="M12 20V4"/><path d="M6 20v-6"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="text-2xl font-bold text-purple-900">{{ $stats['persentase_hadir'] }}%</div>
                    <div class="text-xs text-purple-700 font-medium">Kehadiran</div>
                </div>
            </div>
        </div>

        {{-- Detail Table --}}
        <div class="rounded-xl border border-slate-100 bg-white shadow-sm animate-fade-in-up opacity-0 delay-4">
            <div class="border-b border-slate-100 px-6 py-4">
                <h3 class="text-lg font-semibold text-slate-800">
                    Riwayat Absensi - {{ \Carbon\Carbon::create($tahun, $bulan)->isoFormat('MMMM Y') }}
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-left">
                            <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">#</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Hari</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Status</th>
                            <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($absensiList as $index => $absensi)
                            <tr class="transition-colors duration-150 hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-medium text-slate-700">
                                    {{ $absensi->tanggal->format('d M Y') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">
                                    {{ $absensi->tanggal->isoFormat('dddd') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $absensi->status_badge_class }}">
                                        {{ $absensi->status_label }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $absensi->keterangan ?? '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                            </svg>
                                        </div>
                                        <div class="text-sm font-medium text-slate-500">Tidak ada data absensi</div>
                                        <div class="text-xs text-slate-400">Belum ada catatan absensi untuk bulan ini</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="rounded-xl border border-slate-100 bg-white p-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600">
                    <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-800">Pilih Siswa untuk Melihat Rekap</h3>
            <p class="mt-1 text-sm text-slate-500">Gunakan filter di atas untuk memilih siswa dan periode.</p>
        </div>
    @endif
@endsection
