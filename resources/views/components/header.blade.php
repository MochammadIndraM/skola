{{-- Top Header Bar --}}
<header class="sticky top-0 z-40 flex h-20 flex-shrink-0 items-center justify-between bg-white px-4 shadow-[0_1px_2px_rgba(15,23,42,0.05)] sm:px-8"
    id="header">
    <div class="flex items-center gap-4">
        {{-- Hamburger Button (mobile only) --}}
        <button onclick="toggleSidebar()" id="btn-hamburger"
            class="flex h-10 w-10 items-center justify-center rounded-[10px] border border-slate-200 text-slate-600 transition-all duration-200 hover:bg-slate-100 hover:text-slate-800 lg:hidden"
            aria-label="Buka menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" x2="20" y1="12" y2="12" />
                <line x1="4" x2="20" y1="6" y2="6" />
                <line x1="4" x2="20" y1="18" y2="18" />
            </svg>
        </button>

        <div>
            <div class="text-base font-normal leading-6 text-black">Welcome</div>
            <div class="text-base font-semibold leading-6 text-black">{{ Auth::user()->name }}</div>
        </div>
    </div>

    <div class="flex items-center gap-3 sm:gap-5">
        <div class="hidden text-[13px] font-medium text-slate-500 sm:block" id="currentDate"></div>

        {{-- Notification Button --}}
        <button class="relative flex h-10 w-10 items-center justify-center rounded-[10px] border border-slate-200 bg-white text-slate-500 transition-all duration-200 hover:bg-slate-100 hover:text-slate-800"
            title="Notifikasi" id="btn-notif">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
            </svg>
            <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full border-2 border-white bg-red-500"></span>
        </button>

        {{-- Search Button --}}
        <button class="hidden h-10 w-10 items-center justify-center rounded-[10px] border border-slate-200 bg-white text-slate-500 transition-all duration-200 hover:bg-slate-100 hover:text-slate-800 sm:flex"
            title="Pencarian" id="btn-search">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.3-4.3" />
            </svg>
        </button>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="flex h-10 w-10 items-center justify-center rounded-[10px] border border-slate-200 bg-white text-slate-500 transition-all duration-200 hover:bg-red-50 hover:text-red-500 hover:border-red-200"
                title="Logout">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" x2="9" y1="12" y2="12" />
                </svg>
            </button>
        </form>

        {{-- Avatar --}}
        <div class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-[10px] bg-gradient-to-br from-skola to-skola-accent text-sm font-semibold text-white"
            title="{{ Auth::user()->name }}">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </div>
</header>

@push('scripts')
<script>
    // Date display
    (function() {
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        const now = new Date();
        const dateStr = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now
            .getFullYear();
        document.getElementById('currentDate').textContent = dateStr;
    })();
</script>
@endpush
