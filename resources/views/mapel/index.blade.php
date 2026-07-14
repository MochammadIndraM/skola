@extends('layouts.app')

@section('title', 'Mata Pelajaran - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between animate-fade-in-up opacity-0 delay-1">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Mata Pelajaran</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola data mata pelajaran sekolah</p>
        </div>
        <a href="{{ route('mapel.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-5 py-2.5 text-[13px] font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]"
            id="btn-add-mapel">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            Tambah Mata Pelajaran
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

    {{-- Table Card --}}
    <div class="rounded-xl border border-slate-100 bg-white shadow-sm animate-fade-in-up opacity-0 delay-2">
        {{-- Search --}}
        <div class="border-b border-slate-100 px-5 py-4">
            <form action="{{ route('mapel.index') }}" method="GET" class="flex flex-col gap-3 sm:flex-row sm:items-center" id="search-form">
                <div class="relative flex-1">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode mata pelajaran..."
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 py-2.5 pl-10 pr-4 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20" id="search-input">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-200" id="btn-search">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8" /><path d="m21 21-4.3-4.3" /></svg>
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('mapel.index') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-slate-50" id="btn-clear-search">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="mapel-table">
                <thead>
                    <tr class="border-b border-slate-100 text-left">
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">#</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Kode</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Mata Pelajaran</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Deskripsi</th>
                        <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($mapelList as $mapel)
                        @php
                            $colorPalette = ['blue', 'emerald', 'purple', 'amber', 'rose', 'cyan', 'indigo', 'teal'];
                            $colorIndex = $loop->index % count($colorPalette);
                            $color = $colorPalette[$colorIndex];
                            $iconBg = match($color) {
                                'blue' => 'bg-blue-50 text-blue-600',
                                'emerald' => 'bg-emerald-50 text-emerald-600',
                                'purple' => 'bg-purple-50 text-purple-600',
                                'amber' => 'bg-amber-50 text-amber-600',
                                'rose' => 'bg-rose-50 text-rose-600',
                                'cyan' => 'bg-cyan-50 text-cyan-600',
                                'indigo' => 'bg-indigo-50 text-indigo-600',
                                'teal' => 'bg-teal-50 text-teal-600',
                                default => 'bg-slate-50 text-slate-600',
                            };
                        @endphp
                        <tr class="transition-colors duration-150 hover:bg-slate-50/70" id="mapel-row-{{ $mapel->id }}">
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-400">
                                {{ ($mapelList->currentPage() - 1) * $mapelList->perPage() + $loop->iteration }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-flex items-center justify-center rounded-lg {{ $iconBg }} px-3 py-1.5 text-xs font-bold">
                                    {{ $mapel->kode }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="text-sm font-semibold text-slate-800">{{ $mapel->nama }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="max-w-xs truncate text-sm text-slate-500">{{ $mapel->deskripsi ?? '—' }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('mapel.edit', $mapel) }}"
                                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition-all duration-200 hover:bg-blue-50 hover:text-blue-500"
                                        title="Edit mapel" id="btn-edit-{{ $mapel->id }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" /><path d="m15 5 4 4" /></svg>
                                    </a>
                                    <form action="{{ route('mapel.destroy', $mapel) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Hapus mata pelajaran {{ $mapel->nama }}? Tindakan ini tidak bisa dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition-all duration-200 hover:bg-red-50 hover:text-red-500"
                                            title="Hapus mapel" id="btn-delete-{{ $mapel->id }}">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18" /><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" /><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" /><line x1="10" x2="10" y1="11" y2="17" /><line x1="14" x2="14" y1="11" y2="17" /></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" /><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" /></svg>
                                    </div>
                                    <div class="text-sm font-medium text-slate-500">Tidak ada mata pelajaran ditemukan</div>
                                    <div class="text-xs text-slate-400">Coba ubah kata kunci pencarian Anda</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($mapelList->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
                    <div class="text-xs text-slate-400">
                        Menampilkan <span class="font-semibold text-slate-600">{{ $mapelList->firstItem() }}</span>
                        &ndash; <span class="font-semibold text-slate-600">{{ $mapelList->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-600">{{ $mapelList->total() }}</span> mata pelajaran
                    </div>
                    <div class="flex items-center gap-1">
                        @if ($mapelList->onFirstPage())
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></span>
                        @else
                            <a href="{{ $mapelList->previousPageUrl() }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg></a>
                        @endif
                        @foreach ($mapelList->getUrlRange(max(1, $mapelList->currentPage() - 2), min($mapelList->lastPage(), $mapelList->currentPage() + 2)) as $page => $url)
                            <a href="{{ $url }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-xs font-semibold transition {{ $page === $mapelList->currentPage() ? 'bg-skola text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">{{ $page }}</a>
                        @endforeach
                        @if ($mapelList->hasMorePages())
                            <a href="{{ $mapelList->nextPageUrl() }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></a>
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-300"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg></span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
