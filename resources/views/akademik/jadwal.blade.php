@extends('layouts.app')

@section('title', 'Jadwal Pelajaran - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between animate-fade-in-up opacity-0 delay-1">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Jadwal Pelajaran</h1>
            @if($kelas)
                <p class="mt-1 text-sm text-slate-500">Kelas {{ $kelas->nama_kelas }} - {{ $kelas->tahun_ajaran }}</p>
            @elseif(isset($userRole) && $userRole === 'guru')
                <p class="mt-1 text-sm text-slate-500">Jadwal Mengajar Anda</p>
            @elseif(isset($userRole) && $userRole === 'management')
                <p class="mt-1 text-sm text-slate-500">Semua Jadwal Pelajaran</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-skola"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                <span class="font-medium">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>
    </div>

    @if($message)
        {{-- No Data Message --}}
        <div class="rounded-xl border border-slate-100 bg-white p-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600">
                    <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-800">{{ $message }}</h3>
            <p class="mt-1 text-sm text-slate-500">Silakan hubungi admin untuk informasi lebih lanjut.</p>
        </div>
    @elseif($jadwalPerHari->isEmpty())
        {{-- No Schedule --}}
        <div class="rounded-xl border border-slate-100 bg-white p-16 text-center shadow-sm">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-800">Belum Ada Jadwal</h3>
            <p class="mt-1 text-sm text-slate-500">Jadwal pelajaran belum tersedia.</p>
        </div>
    @else
        {{-- Day Filter Badges --}}
        @php
            $hariUrutan = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
            $hariLabel = [
                'senin' => 'Senin',
                'selasa' => 'Selasa',
                'rabu' => 'Rabu',
                'kamis' => 'Kamis',
                'jumat' => 'Jumat',
                'sabtu' => 'Sabtu',
                'minggu' => 'Minggu'
            ];
            $hariColors = [
                'senin' => 'blue',
                'selasa' => 'purple',
                'rabu' => 'green',
                'kamis' => 'orange',
                'jumat' => 'red',
                'sabtu' => 'indigo',
                'minggu' => 'pink'
            ];
            $selectedHari = request('hari', 'all');
        @endphp

        <div class="mb-5 flex flex-wrap gap-2 animate-fade-in-up opacity-0 delay-2">
            @php
                $totalJadwal = $jadwalPerHari->sum(fn($j) => $j->count());
            @endphp
            <a href="{{ route('akademik.jadwal', request()->except('hari')) }}"
                class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all duration-200 
                {{ $selectedHari === 'all' ? 'bg-slate-700 text-white border-slate-700 shadow-sm' : 'border-slate-200 bg-white text-slate-600 hover:border-slate-400 hover:text-slate-800 hover:bg-slate-50' }}">
                Semua
                <span class="inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full {{ $selectedHari === 'all' ? 'bg-white/25' : 'bg-slate-100' }} px-1 text-[10px] font-bold">{{ $totalJadwal }}</span>
            </a>
            @foreach($hariUrutan as $hari)
                @if(isset($jadwalPerHari[$hari]))
                @php
                    $isActive = $selectedHari === $hari;
                    $count = $jadwalPerHari[$hari]->count();
                    $color = $hariColors[$hari];
                    
                    $activeClasses = match($color) {
                        'blue' => 'bg-blue-500 text-white border-blue-500 shadow-sm',
                        'purple' => 'bg-purple-500 text-white border-purple-500 shadow-sm',
                        'green' => 'bg-green-500 text-white border-green-500 shadow-sm',
                        'orange' => 'bg-orange-500 text-white border-orange-500 shadow-sm',
                        'red' => 'bg-red-500 text-white border-red-500 shadow-sm',
                        'indigo' => 'bg-indigo-500 text-white border-indigo-500 shadow-sm',
                        'pink' => 'bg-pink-500 text-white border-pink-500 shadow-sm',
                        default => 'bg-slate-700 text-white border-slate-700 shadow-sm',
                    };
                    $inactiveClasses = 'border-slate-200 bg-white text-slate-600 hover:border-'.$color.'-300 hover:text-'.$color.'-600 hover:bg-'.$color.'-50';
                @endphp
                <a href="{{ route('akademik.jadwal', array_merge(request()->except('hari'), ['hari' => $hari])) }}"
                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all duration-200 
                    {{ $isActive ? $activeClasses : $inactiveClasses }}">
                    {{ $hariLabel[$hari] }}
                    <span class="inline-flex h-[18px] min-w-[18px] items-center justify-center rounded-full {{ $isActive ? 'bg-white/25' : 'bg-slate-100' }} px-1 text-[10px] font-bold">{{ $count }}</span>
                </a>
                @endif
            @endforeach
        </div>

        {{-- Jadwal Table --}}
        @foreach($hariUrutan as $hari)
            @if(isset($jadwalPerHari[$hari]) && ($selectedHari === 'all' || $selectedHari === $hari))
            @php 
                $color = $hariColors[$hari];
                $bgColor = match($color) {
                    'blue' => 'bg-blue-600',
                    'purple' => 'bg-purple-600',
                    'green' => 'bg-green-600',
                    'orange' => 'bg-orange-600',
                    'red' => 'bg-red-600',
                    'indigo' => 'bg-indigo-600',
                    'pink' => 'bg-pink-600',
                    default => 'bg-slate-600',
                };
            @endphp
            <div class="mb-5 rounded-xl border border-slate-100 bg-white shadow-sm animate-fade-in-up opacity-0 delay-3">
                {{-- Day Header --}}
                <div class="{{ $bgColor }} px-5 py-4 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/>
                        </svg>
                        {{ $hariLabel[$hari] }}
                    </h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold text-white">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                        {{ $jadwalPerHari[$hari]->count() }} Pelajaran
                    </span>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100 text-left">
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">#</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Mata Pelajaran</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Guru</th>
                                @if(!$kelas)
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Kelas</th>
                                @endif
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Ruangan</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold uppercase tracking-wider text-slate-400">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($jadwalPerHari[$hari] as $index => $jadwal)
                            <tr class="transition-colors duration-150 hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-400">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-skola/10 to-skola-accent/10 text-xs font-bold text-skola">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $jadwal->mapel->nama_mapel }}</div>
                                            <div class="text-xs text-slate-500">{{ $jadwal->mapel->kode_mapel }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[10px] font-bold text-emerald-600">
                                            {{ strtoupper(substr($jadwal->guru->name, 0, 2)) }}
                                        </div>
                                        <span class="text-sm text-slate-700">{{ $jadwal->guru->name }}</span>
                                    </div>
                                </td>
                                @if(!$kelas && $jadwal->kelas)
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex items-center rounded-full border border-blue-200 bg-blue-50 px-2.5 py-0.5 text-[11px] font-semibold text-blue-600">
                                        {{ $jadwal->kelas->nama_kelas }}
                                    </span>
                                </td>
                                @endif
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><path d="M13 4h3a2 2 0 0 1 2 2v14"/><path d="M2 20h3"/><path d="M13 20h9"/><path d="M10 12v.01"/><path d="M13 4.562v16.157a1 1 0 0 1-1.242.97L5 20V5.562a2 2 0 0 1 1.515-1.94l4-1A2 2 0 0 1 13 4.561Z"/></svg>
                                        {{ $jadwal->ruangan ?? '—' }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        @endforeach
    @endif
@endsection
