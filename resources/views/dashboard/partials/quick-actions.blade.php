{{-- Quick Actions --}}
<div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm animate-fade-in-up opacity-0 delay-7">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <div class="text-base font-semibold text-slate-900">Aksi Cepat</div>
            <div class="mt-0.5 text-xs text-slate-400">Pintasan menu utama</div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        {{-- Tambah Siswa --}}
        <a href="#" class="group flex flex-col items-center justify-center gap-2.5 rounded-lg border border-slate-200 bg-white px-3 py-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-500 hover:shadow-[0_4px_12px_rgba(59,130,246,0.12)]"
            id="qa-tambah-siswa">
            <div class="flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-blue-50 text-blue-500">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <line x1="19" x2="19" y1="8" y2="14" />
                    <line x1="22" x2="16" y1="11" y2="11" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-slate-700">Tambah Siswa</span>
        </a>

        {{-- Input Absensi --}}
        <a href="#" class="group flex flex-col items-center justify-center gap-2.5 rounded-lg border border-slate-200 bg-white px-3 py-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-500 hover:shadow-[0_4px_12px_rgba(59,130,246,0.12)]"
            id="qa-input-absensi">
            <div class="flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-emerald-50 text-emerald-500">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z" />
                    <path d="m9 15 2 2 4-4" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-slate-700">Input Absensi</span>
        </a>

        {{-- Bayar SPP --}}
        <a href="#" class="group flex flex-col items-center justify-center gap-2.5 rounded-lg border border-slate-200 bg-white px-3 py-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-500 hover:shadow-[0_4px_12px_rgba(59,130,246,0.12)]"
            id="qa-bayar-spp">
            <div class="flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-amber-50 text-amber-500">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="5" rx="2" />
                    <line x1="2" x2="22" y1="10" y2="10" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-slate-700">Bayar SPP</span>
        </a>

        {{-- Atur Jadwal --}}
        <a href="#" class="group flex flex-col items-center justify-center gap-2.5 rounded-lg border border-slate-200 bg-white px-3 py-5 transition-all duration-200 hover:-translate-y-0.5 hover:border-blue-500 hover:shadow-[0_4px_12px_rgba(59,130,246,0.12)]"
            id="qa-atur-jadwal">
            <div class="flex h-[42px] w-[42px] items-center justify-center rounded-[10px] bg-violet-50 text-violet-500">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                    <line x1="16" x2="16" y1="2" y2="6" />
                    <line x1="8" x2="8" y1="2" y2="6" />
                    <line x1="3" x2="21" y1="10" y2="10" />
                </svg>
            </div>
            <span class="text-xs font-semibold text-slate-700">Atur Jadwal</span>
        </a>
    </div>
</div>
