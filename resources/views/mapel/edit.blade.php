@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran - SKOLA')

@section('content')
    <div class="mb-7 flex items-center gap-4 animate-fade-in-up opacity-0 delay-1">
        <a href="{{ route('mapel.index') }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:text-slate-600" id="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit Mata Pelajaran</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui informasi <span class="font-medium text-slate-700">{{ $mapel->nama }}</span></p>
        </div>
    </div>

    <div class="mx-auto max-w-2xl animate-fade-in-up opacity-0 delay-2">
        <form action="{{ route('mapel.update', $mapel) }}" method="POST" class="rounded-xl border border-slate-100 bg-white shadow-sm" id="edit-mapel-form">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 text-sm font-bold text-indigo-600">
                        {{ $mapel->kode }}
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">{{ $mapel->nama }}</h2>
                        <p class="text-xs text-slate-400">Kode: {{ $mapel->kode }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 px-6 py-6">
                <div>
                    <label for="kode" class="mb-1.5 block text-sm font-medium text-slate-700">Kode <span class="text-red-400">*</span></label>
                    <input type="text" name="kode" id="kode" value="{{ old('kode', $mapel->kode) }}" required maxlength="10"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20 uppercase"
                        placeholder="Contoh: MTK, BIN, FIS" style="text-transform: uppercase;">
                    @error('kode') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Mata Pelajaran <span class="text-red-400">*</span></label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $mapel->nama) }}" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Contoh: Matematika, Bahasa Indonesia">
                    @error('nama') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-slate-700">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20 resize-none"
                        placeholder="Deskripsi singkat mata pelajaran (opsional)">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 px-6 py-4">
                <a href="{{ route('mapel.index') }}" class="inline-flex items-center rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-50" id="btn-cancel">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-6 py-2.5 text-sm font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]" id="btn-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" /></svg>
                    Perbarui Mata Pelajaran
                </button>
            </div>
        </form>
    </div>
@endsection
