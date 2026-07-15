@extends('layouts.app')

@section('title', 'Input Absensi - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 animate-fade-in-up opacity-0 delay-1">
        <div class="flex items-center gap-3 text-sm text-slate-500 mb-3">
            <a href="{{ route('absensi.index') }}" class="hover:text-skola transition">Absensi</a>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            <span class="text-slate-700 font-medium">Input Absensi</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Input Absensi Siswa</h1>
        <p class="mt-1 text-sm text-slate-500">Catat kehadiran siswa untuk tanggal tertentu</p>
    </div>

    {{-- Flash Messages --}}
    @if (session('error'))
        <div class="mb-5 flex items-center gap-3 rounded-lg border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0"><circle cx="12" cy="12" r="10" /><line x1="15" x2="9" y1="9" y2="15" /><line x1="9" x2="15" y1="9" y2="15" /></svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- Selection Form --}}
    <div class="mb-5 rounded-xl border border-slate-100 bg-white p-6 shadow-sm animate-fade-in-up opacity-0 delay-2">
        <h3 class="mb-4 text-base font-semibold text-slate-800">Pilih Kelas dan Tanggal</h3>
        <form action="{{ route('absensi.create') }}" method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Kelas <span class="text-red-500">*</span></label>
                <select name="kelas_id" required
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                    <option value="">Pilih Kelas</option>
                    @foreach($kelasList as $kelasOption)
                        <option value="{{ $kelasOption->id }}" {{ $kelasId == $kelasOption->id ? 'selected' : '' }}>
                            {{ $kelasOption->nama }} - {{ $kelasOption->tahun_ajaran }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ $tanggal }}" required
                    class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-skola px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-skola-dark">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Tampilkan Form
                </button>
            </div>
        </form>
    </div>

    @if($kelas && $siswaList->isNotEmpty())
        {{-- Absensi Form --}}
        <form action="{{ route('absensi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelasId }}">
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

            <div class="rounded-xl border border-slate-100 bg-white shadow-sm animate-fade-in-up opacity-0 delay-3">
                {{-- Header --}}
                <div class="border-b border-slate-100 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800">{{ $kelas->nama }}</h3>
                            <p class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="setAll('hadir')" class="inline-flex items-center gap-1.5 rounded-lg border border-green-200 bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-600 transition hover:bg-green-100">
                                Semua Hadir
                            </button>
                            <button type="button" onclick="setAll('alpa')" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                Semua Alpa
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left bg-slate-50">
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">#</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">NIS</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Siswa</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Status Kehadiran</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($siswaList as $index => $siswa)
                                @php
                                    $existingStatus = $existingAbsensi->get($siswa->id, 'hadir');
                                @endphp
                                <tr class="transition-colors duration-150 hover:bg-slate-50/70">
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-400">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600 font-medium">
                                        {{ $siswa->nis }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-600">
                                                {{ strtoupper(substr($siswa->name, 0, 2)) }}
                                            </div>
                                            <span class="font-semibold text-slate-800">{{ $siswa->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex gap-2">
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="hadir" 
                                                    {{ $existingStatus == 'hadir' ? 'checked' : '' }}
                                                    class="h-4 w-4 border-gray-300 text-green-600 focus:ring-green-500">
                                                <span class="text-sm font-medium text-green-600">Hadir</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="izin" 
                                                    {{ $existingStatus == 'izin' ? 'checked' : '' }}
                                                    class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500">
                                                <span class="text-sm font-medium text-blue-600">Izin</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="sakit" 
                                                    {{ $existingStatus == 'sakit' ? 'checked' : '' }}
                                                    class="h-4 w-4 border-gray-300 text-yellow-600 focus:ring-yellow-500">
                                                <span class="text-sm font-medium text-yellow-600">Sakit</span>
                                            </label>
                                            <label class="flex items-center gap-2 cursor-pointer">
                                                <input type="radio" name="absensi[{{ $siswa->id }}][status]" value="alpa" 
                                                    {{ $existingStatus == 'alpa' ? 'checked' : '' }}
                                                    class="h-4 w-4 border-gray-300 text-red-600 focus:ring-red-500">
                                                <span class="text-sm font-medium text-red-600">Alpa</span>
                                            </label>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <input type="text" name="absensi[{{ $siswa->id }}][keterangan]" placeholder="Keterangan (opsional)"
                                            class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 focus:border-skola focus:ring-2 focus:ring-skola/20 outline-none">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Actions --}}
                <div class="border-t border-slate-100 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <a href="{{ route('absensi.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                            Simpan Absensi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @elseif($kelasId)
        <div class="rounded-xl border border-slate-100 bg-white p-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-yellow-50">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-yellow-600">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-800">Tidak Ada Siswa</h3>
            <p class="mt-1 text-sm text-slate-500">Kelas yang dipilih belum memiliki siswa.</p>
        </div>
    @endif

    <script>
        function setAll(status) {
            document.querySelectorAll('input[type="radio"][value="' + status + '"]').forEach(radio => {
                radio.checked = true;
            });
        }
    </script>
@endsection
