@extends('layouts.app')

@section('title', 'Manajemen Kelas - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between animate-fade-in-up opacity-0 delay-1">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Kelas</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola data kelas dan wali kelas</p>
        </div>
        <a href="{{ route('kelas.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-5 py-2.5 text-[13px] font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]"
            id="btn-add-kelas">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            Tambah Kelas
        </a>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-5 flex items-center gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-700 animate-fade-in-up opacity-0" id="flash-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" /><polyline points="22 4 12 14.01 9 11.01" /></svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700 animate-fade-in-up opacity-0" id="flash-error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><circle cx="12" cy="12" r="10" /><line x1="15" x2="9" y1="9" y2="15" /><line x1="9" x2="15" y1="9" y2="15" /></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Tingkat Filter Badges --}}
    <div class="mb-5 flex flex-wrap gap-2 animate-fade-in-up opacity-0 delay-2" id="tingkat-filters">
        @php
            $tingkats = [
                'all' => ['label' => 'Semua', 'color' => 'slate'],
                '10' => ['label' => 'Kelas 10', 'color' => 'blue'],
                '11' => ['label' => 'Kelas 11', 'color' => 'emerald'],
                '12' => ['label' => 'Kelas 12', 'color' => 'purple'],
            ];
            $currentTingkat = request('tingkat', 'all');
        @endphp

        @foreach ($tingkats as $key => $info)
            @php
                $isActive = $currentTingkat === $key;
                $count = $key === 'all' ? ($tingkatCounts->sum()) : ($tingkatCounts[$key] ?? 0);

                $activeClasses = match($info['color']) {
                    'blue' => 'bg-blue-500 text-white border-blue-500 shadow-[0_2px_8px_rgba(59,130,246,0.3)]',
                    'emerald' => 'bg-emerald-500 text-white border-emerald-500 shadow-[0_2px_8px_rgba(16,185,129,0.3)]',
                    'purple' => 'bg-purple-500 text-white border-purple-500 shadow-[0_2px_8px_rgba(168,85,247,0.3)]',
                    default => 'bg-slate-700 text-white border-slate-700 shadow-[0_2px_8px_rgba(51,65,85,0.3)]',
                };
                $inactiveClasses = match($info['color']) {
                    'blue' => 'border-slate-200 bg-white text-slate-600 hover:border-blue-300 hover:text-blue-600 hover:bg-blue-50',
                    'emerald' => 'border-slate-200 bg-white text-slate-600 hover:border-emerald-300 hover:text-emerald-600 hover:bg-emerald-50',
                    'purple' => 'border-slate-200 bg-white text-slate-600 hover:border-purple-300 hover:text-purple-600 hover:bg-purple-50',
                    default => 'border-slate-200 bg-white text-slate-600 hover:border-slate-400 hover:text-slate-800 hover:bg-slate-50',
                };
            @endphp
            <a href="{{ route('kelas.index', array_merge(request()->except('tingkat', 'page'), $key !== 'all' ? ['tingkat' => $key] : [])) }}"
                class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all duration-200 {{ $isActive ? $activeClasses : $inactiveClasses }}"
                id="filter-tingkat-{{ $key }}">
                {{ $info['label'] }}
                <span class="inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full {{ $isActive ? 'bg-white/25' : 'bg-slate-100' }} px-1 text-[10px] font-bold">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Table Card --}}
    <div class="rounded-xl border border-slate-100 bg-white shadow-sm animate-fade-in-up opacity-0 delay-3">
        {{-- Search --}}
        <div class="border-b border-slate-100 px-5 py-4">
            <form action="{{ route('kelas.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center" id="search-form">
                @if (request('tingkat'))
                    <input type="hidden" name="tingkat" value="{{ request('tingkat') }}">
                @endif
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas atau wali kelas..."
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20" id="search-input">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-200" id="btn-search">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('kelas.index', request('tingkat') ? ['tingkat' => request('tingkat')] : []) }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-50" id="btn-clear-search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="kelas-table">
                <thead>
                    <tr class="border-b border-slate-100 text-left">
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">#</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Kelas</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Tingkat</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Tahun Ajaran</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Wali Kelas</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah Siswa</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($kelasList as $kelas)
                        @php
                            $tingkatBadge = match($kelas->tingkat) {
                                '10' => 'bg-blue-50 text-blue-600 border-blue-200',
                                '11' => 'bg-emerald-50 text-emerald-600 border-emerald-200',
                                '12' => 'bg-purple-50 text-purple-600 border-purple-200',
                                default => 'bg-slate-50 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <tr class="transition-colors duration-150 hover:bg-slate-50/70" id="kelas-row-{{ $kelas->id }}">
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-400">
                                {{ ($kelasList->currentPage() - 1) * $kelasList->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-skola/10 to-skola-accent/10 text-xs font-bold text-skola">
                                        {{ $kelas->nama }}
                                    </div>
                                    <div class="text-sm font-semibold text-slate-800">{{ $kelas->nama }}</div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $tingkatBadge }}">
                                    Kelas {{ $kelas->tingkat }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $kelas->tahun_ajaran }}</td>
                            <td class="px-5 py-3.5">
                                @if ($kelas->waliKelas)
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-600">
                                            {{ strtoupper(substr($kelas->waliKelas->name, 0, 2)) }}
                                        </div>
                                        <span class="text-sm text-slate-700">{{ $kelas->waliKelas->name }}</span>
                                    </div>
                                @else
                                    <span class="text-sm text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex h-6 min-w-[24px] items-center justify-center rounded-md bg-slate-100 px-2 text-xs font-bold text-slate-600">
                                        {{ $kelas->siswa_count ?? $kelas->siswa->count() }}
                                    </span>
                                    <span class="text-xs text-slate-400">siswa</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('kelas.edit', $kelas) }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition-all duration-200 hover:bg-blue-50 hover:text-blue-500"
                                        title="Edit kelas" id="btn-edit-{{ $kelas->id }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /><path d="m15 5 4 4" /></svg>
                                    </a>
                                    <form action="{{ route('kelas.destroy', $kelas) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus kelas {{ $kelas->nama }}? Tindakan ini tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition-all duration-200 hover:bg-red-50 hover:text-red-500"
                                            title="Hapus kelas" id="btn-delete-{{ $kelas->id }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" /><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" /><line x1="10" x2="10" y1="11" y2="17" /><line x1="14" x2="14" y1="11" y2="17" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><path d="M13 4h3a2 2 0 0 1 2 2v14" /><path d="M2 20h3" /><path d="M13 20h9" /><path d="M10 12v.01" /><path d="M13 4.562v16.157a1 1 0 0 1-1.242.97L5 20V5.562a2 2 0 0 1 1.515-1.94l4-1A2 2 0 0 1 13 4.561Z" /></svg>
                                    </div>
                                    <div class="text-sm font-medium text-slate-500">Tidak ada kelas ditemukan</div>
                                    <div class="text-xs text-slate-400">Coba ubah filter atau kata kunci pencarian Anda</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($kelasList->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
                    <div class="text-xs text-slate-400">
                        Menampilkan <span class="font-semibold text-slate-600">{{ $kelasList->firstItem() }}</span>
                        &ndash; <span class="font-semibold text-slate-600">{{ $kelasList->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-600">{{ $kelasList->total() }}</span> kelas
                    </div>
                    <div class="flex items-center gap-1">
                        @if ($kelasList->onFirstPage())
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></span>
                        @else
                            <a href="{{ $kelasList->previousPageUrl() }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></a>
                        @endif
                        @foreach ($kelasList->getUrlRange(max(1, $kelasList->currentPage() - 2), min($kelasList->lastPage(), $kelasList->currentPage() + 2)) as $page => $url)
                            <a href="{{ $url }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-xs font-semibold transition {{ $page === $kelasList->currentPage() ? 'bg-skola text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">{{ $page }}</a>
                        @endforeach
                        @if ($kelasList->hasMorePages())
                            <a href="{{ $kelasList->nextPageUrl() }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></a>
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
