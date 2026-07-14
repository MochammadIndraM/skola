@extends('layouts.app')

@section('title', 'Dashboard - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between animate-fade-in-up opacity-0 delay-1">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan data dan aktivitas sekolah hari ini</p>
        </div>
        <button class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-5 py-2.5 text-[13px] font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]"
            id="btn-download-report">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" x2="12" y1="15" y2="3" />
            </svg>
            Unduh Laporan
        </button>
    </div>

    {{-- Stats Cards --}}
    <div class="mb-7">
        @include('dashboard.partials.stats')
    </div>

    {{-- Charts --}}
    <div class="mb-7">
        @include('dashboard.partials.charts')
    </div>

    {{-- Bottom Row: Activity, Schedule, Quick Actions --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 xl:grid-cols-3">
        @include('dashboard.partials.activity')
        @include('dashboard.partials.schedule')
        @include('dashboard.partials.quick-actions')
    </div>
@endsection

@push('scripts')
<script>
    // Nav link active state (only for placeholder links)
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            // Only prevent default for placeholder links
            if (this.getAttribute('href') === '#') {
                e.preventDefault();
            }
            document.querySelectorAll('.nav-link').forEach(l => {
                l.classList.remove('active', 'bg-white/[0.12]', 'text-white');
                l.classList.add('text-slate-400');
            });
            this.classList.add('active', 'bg-white/[0.12]', 'text-white');
            this.classList.remove('text-slate-400');
        });
    });

    // Stat card number animation
    function animateValue(el, start, end, duration) {
        let startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.floor(start + (end - start) * eased);
            el.textContent = current.toLocaleString('id-ID');
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            const statSiswa = document.querySelector('#stat-siswa .text-\\[28px\\]');
            const statGuru = document.querySelector('#stat-guru .text-\\[28px\\]');
            const statKelas = document.querySelector('#stat-kelas .text-\\[28px\\]');
            if (statSiswa) animateValue(statSiswa, 0, 1248, 1200);
            if (statGuru) animateValue(statGuru, 0, 86, 1000);
            if (statKelas) animateValue(statKelas, 0, 42, 800);
        }, 400);
    });
</script>
@endpush
