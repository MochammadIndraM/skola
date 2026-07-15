{{-- Sidebar Navigation --}}
{{-- Overlay (mobile only) --}}
<div id="sidebarOverlay"
    class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm transition-opacity duration-300 lg:hidden opacity-0 pointer-events-none"
    onclick="toggleSidebar()">
</div>

<aside id="sidebar"
    class="fixed left-0 top-0 z-50 flex h-screen w-[256px] flex-shrink-0 flex-col bg-skola text-white transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
    {{-- Brand --}}
    <div class="px-7 pt-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="h-6 w-6 flex-shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 22v-4a2 2 0 1 0-4 0v4" />
                    <path d="m18 10 4 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-8l4-2" />
                    <path d="M18 5v17" />
                    <path d="m4 6 8-4 8 4" />
                    <path d="M6 5v17" />
                    <circle cx="12" cy="9" r="2" />
                </svg>
                <div class="text-base font-bold leading-6 tracking-wide">SKOLA</div>
            </div>

            {{-- Close button (mobile only) --}}
            <button onclick="toggleSidebar()"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-white/70 transition hover:bg-white/10 hover:text-white lg:hidden"
                aria-label="Tutup menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
        <div class="mt-1 max-w-[140px] text-[10px] font-semibold leading-[15px] text-white/90">
            Sistem Kelola Operasional &amp; Layanan Akademik
        </div>
        <div class="mt-4 h-px w-full bg-slate-400/50"></div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav flex-1 overflow-y-auto px-3 pb-8 pt-5">
        {{-- MENU UTAMA --}}
        <div class="mb-1 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">MENU UTAMA</div>

        <a href="{{ route('dashboard') }}"
            class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('dashboard') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
            id="nav-dashboard">
            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="7" height="7" rx="1" />
                <rect x="14" y="3" width="7" height="7" rx="1" />
                <rect x="3" y="14" width="7" height="7" rx="1" />
                <rect x="14" y="14" width="7" height="7" rx="1" />
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="#"
            class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium text-slate-400 transition-all duration-200 hover:bg-white/[0.08] hover:text-white"
            id="nav-informasi">
            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 16v-4" />
                <path d="M12 8h.01" />
            </svg>
            <span>Pusat Informasi</span>
        </a>

        {{-- DATA MASTER - Only for management roles --}}
        @if (auth()->user()->canManage())
            <div class="mb-1 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">DATA MASTER</div>

            <a href="{{ route('users.index') }}"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('users.*') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
                id="nav-users">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>Manajemen User</span>
            </a>

            <a href="{{ route('kelas.index') }}"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('kelas.*') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
                id="nav-kelas">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 4h3a2 2 0 0 1 2 2v14" />
                    <path d="M2 20h3" />
                    <path d="M13 20h9" />
                    <path d="M10 12v.01" />
                    <path d="M13 4.562v16.157a1 1 0 0 1-1.242.97L5 20V5.562a2 2 0 0 1 1.515-1.94l4-1A2 2 0 0 1 13 4.561Z" />
                </svg>
                <span>Manajemen Kelas</span>
            </a>

            <a href="{{ route('mapel.index') }}"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('mapel.*') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
                id="nav-mapel">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                </svg>
                <span>Mata Pelajaran</span>
            </a>
        @endif

        {{-- AKADEMIK --}}
        <div class="mb-1 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">AKADEMIK</div>

        <a href="{{ route('akademik.jadwal') }}"
            class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('akademik.jadwal') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
            id="nav-jadwal">
            <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                <line x1="16" x2="16" y1="2" y2="6" />
                <line x1="8" x2="8" y1="2" y2="6" />
                <line x1="3" x2="21" y1="10" y2="10" />
            </svg>
            <span>Jadwal Pelajaran</span>
        </a>

        @if (auth()->user()->isSiswa())
            <a href="{{ route('absensi.rekap') }}"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('absensi.rekap') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
                id="nav-rekap-absensi">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="15" x2="15" y2="15"/>
                </svg>
                <span>Rekap Absensi</span>
            </a>
        @else
            <a href="{{ route('absensi.index') }}"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-all duration-200 hover:bg-white/[0.08] {{ request()->routeIs('absensi.*') ? 'active bg-white/[0.12] text-white' : 'text-slate-400 hover:text-white' }}"
                id="nav-absensi">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <path d="m9 15 2 2 4-4"/>
                </svg>
                <span>Absensi</span>
            </a>
        @endif

        {{-- ADMINISTRASI & KEUANGAN - Only for management + staff --}}
        @if (auth()->user()->canManage() || auth()->user()->isStaff())
            <div class="mb-1 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">ADMINISTRASI
                &amp; KEUANGAN</div>

            <a href="#"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium text-slate-400 transition-all duration-200 hover:bg-white/[0.08] hover:text-white"
                id="nav-spp">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="14" x="2" y="5" rx="2" />
                    <line x1="2" x2="22" y1="10" y2="10" />
                </svg>
                <span>Tagihan SPP</span>
            </a>

            <a href="#"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium text-slate-400 transition-all duration-200 hover:bg-white/[0.08] hover:text-white"
                id="nav-transaksi">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                    <path d="M3 3v5h5" />
                    <path d="M12 7v5l4 2" />
                </svg>
                <span>Riwayat Transaksi</span>
            </a>
        @endif

        {{-- INTEGRASI SISTEM - Only for management --}}
        @if (auth()->user()->canManage())
            <div class="mb-1 mt-6 px-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">INTEGRASI SISTEM
            </div>

            <a href="#"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium text-slate-400 transition-all duration-200 hover:bg-white/[0.08] hover:text-white"
                id="nav-smartgate">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <rect width="16" height="16" x="4" y="4" rx="2" />
                    <rect width="6" height="6" x="9" y="9" />
                    <path d="M15 2v2" />
                    <path d="M15 20v2" />
                    <path d="M2 15h2" />
                    <path d="M2 9h2" />
                    <path d="M20 15h2" />
                    <path d="M20 9h2" />
                    <path d="M9 2v2" />
                    <path d="M9 20v2" />
                </svg>
                <span>Monitoring Smart Gate</span>
            </a>

            <a href="#"
                class="nav-link group relative flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium text-slate-400 transition-all duration-200 hover:bg-white/[0.08] hover:text-white"
                id="nav-settings">
                <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path
                        d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <span>Pengaturan Sistem</span>
            </a>
        @endif
    </nav>
</aside>
