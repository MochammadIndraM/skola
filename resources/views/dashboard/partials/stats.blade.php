{{-- Statistics Cards --}}
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    {{-- Total Siswa --}}
    <div class="stat-card card-blue group relative overflow-hidden rounded-xl border border-slate-100 bg-white p-[22px] shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md animate-fade-in-up opacity-0 delay-2"
        id="stat-siswa">
        <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-blue-50 text-blue-500">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-500">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <polyline points="18 15 12 9 6 15" />
                </svg>
                +12%
            </span>
        </div>
        <div class="text-[28px] font-bold leading-tight text-slate-900">1.248</div>
        <div class="mt-1 text-[13px] font-medium text-slate-500">Total Siswa Aktif</div>
    </div>

    {{-- Total Guru --}}
    <div class="stat-card card-green group relative overflow-hidden rounded-xl border border-slate-100 bg-white p-[22px] shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md animate-fade-in-up opacity-0 delay-3"
        id="stat-guru">
        <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-emerald-50 text-emerald-500">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-500">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <polyline points="18 15 12 9 6 15" />
                </svg>
                +3%
            </span>
        </div>
        <div class="text-[28px] font-bold leading-tight text-slate-900">86</div>
        <div class="mt-1 text-[13px] font-medium text-slate-500">Total Guru & Staff</div>
    </div>

    {{-- Total Kelas --}}
    <div class="stat-card card-amber group relative overflow-hidden rounded-xl border border-slate-100 bg-white p-[22px] shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md animate-fade-in-up opacity-0 delay-4"
        id="stat-kelas">
        <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-amber-50 text-amber-500">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 4h3a2 2 0 0 1 2 2v14" />
                    <path d="M2 20h3" />
                    <path d="M13 20h9" />
                    <path d="M10 12v.01" />
                    <path d="M13 4.562v16.157a1 1 0 0 1-1.242.97L5 20V5.562a2 2 0 0 1 1.515-1.94l4-1A2 2 0 0 1 13 4.561Z" />
                </svg>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-500">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <polyline points="18 15 12 9 6 15" />
                </svg>
                +6%
            </span>
        </div>
        <div class="text-[28px] font-bold leading-tight text-slate-900">42</div>
        <div class="mt-1 text-[13px] font-medium text-slate-500">Total Kelas</div>
    </div>

    {{-- Pendapatan SPP --}}
    <div class="stat-card card-purple group relative overflow-hidden rounded-xl border border-slate-100 bg-white p-[22px] shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md animate-fade-in-up opacity-0 delay-5"
        id="stat-spp">
        <div class="mb-4 flex items-start justify-between">
            <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-violet-50 text-violet-500">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" x2="12" y1="2" y2="22" />
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                </svg>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-500">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
                -5%
            </span>
        </div>
        <div class="text-[28px] font-bold leading-tight text-slate-900">Rp 42,8jt</div>
        <div class="mt-1 text-[13px] font-medium text-slate-500">Pendapatan SPP Bulan Ini</div>
    </div>
</div>
