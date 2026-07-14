{{-- Charts Row --}}
<div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.6fr_1fr]">
    {{-- Attendance Chart --}}
    <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm animate-fade-in-up opacity-0 delay-5">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <div class="text-base font-semibold text-slate-900">Statistik Kehadiran Mingguan</div>
                <div class="mt-0.5 text-xs text-slate-400">7 hari terakhir</div>
            </div>
            <button class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-500 transition hover:bg-blue-100">
                Lihat Detail
            </button>
        </div>
        <div class="relative h-[260px] w-full">
            <canvas id="attendanceChart"></canvas>
        </div>
        <div class="mt-4 flex flex-wrap gap-4">
            <div class="flex items-center gap-2 text-[13px] text-slate-500">
                <span class="h-2.5 w-2.5 rounded-sm" style="background:#3B82F6"></span> Hadir
            </div>
            <div class="flex items-center gap-2 text-[13px] text-slate-500">
                <span class="h-2.5 w-2.5 rounded-sm" style="background:#F59E0B"></span> Izin
            </div>
            <div class="flex items-center gap-2 text-[13px] text-slate-500">
                <span class="h-2.5 w-2.5 rounded-sm" style="background:#EF4444"></span> Alpha
            </div>
        </div>
    </div>

    {{-- SPP Donut Chart --}}
    <div class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm animate-fade-in-up opacity-0 delay-6">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <div class="text-base font-semibold text-slate-900">Status Pembayaran SPP</div>
                <div class="mt-0.5 text-xs text-slate-400">Bulan Juli 2026</div>
            </div>
            <button class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-500 transition hover:bg-blue-100">
                Detail
            </button>
        </div>
        <div class="relative flex h-[220px] items-center justify-center">
            <canvas id="sppChart"></canvas>
            <div class="absolute text-center">
                <div class="text-[28px] font-bold text-slate-900">78%</div>
                <div class="text-xs text-slate-400">Lunas</div>
            </div>
        </div>
        <div class="mt-4 flex flex-wrap justify-center gap-4">
            <div class="flex items-center gap-2 text-[13px] text-slate-500">
                <span class="h-2.5 w-2.5 rounded-sm" style="background:#10B981"></span> Lunas (975)
            </div>
            <div class="flex items-center gap-2 text-[13px] text-slate-500">
                <span class="h-2.5 w-2.5 rounded-sm" style="background:#F59E0B"></span> Belum (198)
            </div>
            <div class="flex items-center gap-2 text-[13px] text-slate-500">
                <span class="h-2.5 w-2.5 rounded-sm" style="background:#EF4444"></span> Tunggakan (75)
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    // Attendance Bar Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(attendanceCtx, {
        type: 'bar',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Hadir',
                data: [1180, 1195, 1210, 1165, 1200, 890, 0],
                backgroundColor: '#3B82F6',
                borderRadius: 6,
                borderSkipped: false,
                barPercentage: 0.6,
                categoryPercentage: 0.7,
            }, {
                label: 'Izin',
                data: [35, 28, 22, 45, 30, 15, 0],
                backgroundColor: '#F59E0B',
                borderRadius: 6,
                borderSkipped: false,
                barPercentage: 0.6,
                categoryPercentage: 0.7,
            }, {
                label: 'Alpha',
                data: [33, 25, 16, 38, 18, 10, 0],
                backgroundColor: '#EF4444',
                borderRadius: 6,
                borderSkipped: false,
                barPercentage: 0.6,
                categoryPercentage: 0.7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleFont: { family: 'Poppins', size: 13 },
                    bodyFont: { family: 'Poppins', size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Poppins', size: 12 }, color: '#94A3B8' },
                    border: { display: false },
                },
                y: {
                    grid: { color: '#F1F5F9', drawBorder: false },
                    ticks: { font: { family: 'Poppins', size: 11 }, color: '#94A3B8', stepSize: 400 },
                    border: { display: false },
                    beginAtZero: true,
                }
            }
        }
    });

    // SPP Donut Chart
    const sppCtx = document.getElementById('sppChart').getContext('2d');
    new Chart(sppCtx, {
        type: 'doughnut',
        data: {
            labels: ['Lunas', 'Belum Bayar', 'Tunggakan'],
            datasets: [{
                data: [975, 198, 75],
                backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                borderWidth: 0,
                cutout: '72%',
                borderRadius: 4,
                spacing: 3,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0F172A',
                    titleFont: { family: 'Poppins', size: 13 },
                    bodyFont: { family: 'Poppins', size: 12 },
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + ' siswa';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
