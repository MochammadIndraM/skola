{{-- Today's Schedule --}}
<div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm animate-fade-in-up opacity-0 delay-7">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <div class="text-base font-semibold text-slate-900">Jadwal Hari Ini</div>
            <div class="mt-0.5 text-xs text-slate-400" id="scheduleDate"></div>
        </div>
    </div>

    <div class="flex flex-col gap-2.5">
        {{-- Schedule Item 1 --}}
        <div class="flex items-center gap-3.5 rounded-lg border border-slate-100 bg-slate-50 px-3.5 py-3 transition-colors hover:bg-slate-100">
            <div class="min-w-[52px] rounded-md bg-blue-50 px-2 py-1.5 text-center text-xs font-semibold text-skola">
                07:30
            </div>
            <div class="flex-1">
                <div class="text-[13px] font-semibold text-slate-800">Upacara Bendera</div>
                <div class="mt-0.5 text-[11px] text-slate-400">Seluruh siswa • Lapangan</div>
            </div>
            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-500">
                Selesai
            </span>
        </div>

        {{-- Schedule Item 2 --}}
        <div class="flex items-center gap-3.5 rounded-lg border border-slate-100 bg-slate-50 px-3.5 py-3 transition-colors hover:bg-slate-100">
            <div class="min-w-[52px] rounded-md bg-blue-50 px-2 py-1.5 text-center text-xs font-semibold text-skola">
                08:00
            </div>
            <div class="flex-1">
                <div class="text-[13px] font-semibold text-slate-800">Matematika</div>
                <div class="mt-0.5 text-[11px] text-slate-400">X-A • Ruang 101</div>
            </div>
            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-500">
                Berlangsung
            </span>
        </div>

        {{-- Schedule Item 3 --}}
        <div class="flex items-center gap-3.5 rounded-lg border border-slate-100 bg-slate-50 px-3.5 py-3 transition-colors hover:bg-slate-100">
            <div class="min-w-[52px] rounded-md bg-blue-50 px-2 py-1.5 text-center text-xs font-semibold text-skola">
                09:30
            </div>
            <div class="flex-1">
                <div class="text-[13px] font-semibold text-slate-800">Bahasa Indonesia</div>
                <div class="mt-0.5 text-[11px] text-slate-400">XI-IPA 1 • Ruang 205</div>
            </div>
            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-500">
                Mendatang
            </span>
        </div>

        {{-- Schedule Item 4 --}}
        <div class="flex items-center gap-3.5 rounded-lg border border-slate-100 bg-slate-50 px-3.5 py-3 transition-colors hover:bg-slate-100">
            <div class="min-w-[52px] rounded-md bg-blue-50 px-2 py-1.5 text-center text-xs font-semibold text-skola">
                11:00
            </div>
            <div class="flex-1">
                <div class="text-[13px] font-semibold text-slate-800">Fisika</div>
                <div class="mt-0.5 text-[11px] text-slate-400">XII-IPA 2 • Lab Fisika</div>
            </div>
            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-500">
                Mendatang
            </span>
        </div>

        {{-- Schedule Item 5 --}}
        <div class="flex items-center gap-3.5 rounded-lg border border-slate-100 bg-slate-50 px-3.5 py-3 transition-colors hover:bg-slate-100">
            <div class="min-w-[52px] rounded-md bg-blue-50 px-2 py-1.5 text-center text-xs font-semibold text-skola">
                13:00
            </div>
            <div class="flex-1">
                <div class="text-[13px] font-semibold text-slate-800">Rapat Guru</div>
                <div class="mt-0.5 text-[11px] text-slate-400">Semua Guru • Aula</div>
            </div>
            <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-500">
                Mendatang
            </span>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function() {
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        const now = new Date();
        const el = document.getElementById('scheduleDate');
        if (el) {
            el.textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now
                .getFullYear();
        }
    })();
</script>
@endpush
