@extends('layouts.app')

@section('title', 'Edit Kelas - SKOLA')

@section('content')
    <div class="mb-7 flex items-center gap-4 animate-fade-in-up opacity-0 delay-1">
        <a href="{{ route('kelas.index') }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:text-slate-600" id="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit Kelas</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui informasi kelas <span class="font-medium text-slate-700">{{ $kelas->nama }}</span></p>
        </div>
    </div>

    <div class="mx-auto max-w-2xl animate-fade-in-up opacity-0 delay-2">
        <form action="{{ route('kelas.update', $kelas) }}" method="POST" class="rounded-xl border border-slate-100 bg-white shadow-sm" id="edit-kelas-form">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-skola/10 to-skola-accent/10 text-sm font-bold text-skola">
                        {{ $kelas->nama }}
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">{{ $kelas->nama }}</h2>
                        <p class="text-xs text-slate-400">Kelas {{ $kelas->tingkat }} &middot; {{ $kelas->tahun_ajaran }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 px-6 py-6">
                <div>
                    <label for="nama" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Kelas <span class="text-red-400">*</span></label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $kelas->nama) }}" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Contoh: X-A, XI-IPA 1">
                    @error('nama') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tingkat" class="mb-1.5 block text-sm font-medium text-slate-700">Tingkat <span class="text-red-400">*</span></label>
                    <select name="tingkat" id="tingkat" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20">
                        <option value="10" {{ old('tingkat', $kelas->tingkat) === '10' ? 'selected' : '' }}>Kelas 10</option>
                        <option value="11" {{ old('tingkat', $kelas->tingkat) === '11' ? 'selected' : '' }}>Kelas 11</option>
                        <option value="12" {{ old('tingkat', $kelas->tingkat) === '12' ? 'selected' : '' }}>Kelas 12</option>
                    </select>
                    @error('tingkat') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tahun_ajaran" class="mb-1.5 block text-sm font-medium text-slate-700">Tahun Ajaran <span class="text-red-400">*</span></label>
                    <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="2025/2026">
                    @error('tahun_ajaran') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="wali_kelas_id" class="mb-1.5 block text-sm font-medium text-slate-700">Wali Kelas</label>
                    <select name="wali_kelas_id" id="wali_kelas_id"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20">
                        <option value="">Pilih wali kelas...</option>
                        @foreach ($guruList as $guru)
                            <option value="{{ $guru->id }}" {{ old('wali_kelas_id', $kelas->wali_kelas_id) == $guru->id ? 'selected' : '' }}>{{ $guru->name }}</option>
                        @endforeach
                    </select>
                    @error('wali_kelas_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 px-6 py-4">
                <a href="{{ route('kelas.index') }}" class="inline-flex items-center rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-50" id="btn-cancel">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-6 py-2.5 text-sm font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]" id="btn-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" /><polyline points="17 21 17 13 7 13 7 21" /><polyline points="7 3 7 8 15 8" /></svg>
                    Perbarui Kelas
                </button>
            </div>
        </form>
    </div>
@endsection
