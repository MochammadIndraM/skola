<?php

namespace Database\Seeders;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AbsensiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all students
        $siswaList = User::where('role', 'siswa')
            ->whereNotNull('kelas_id')
            ->get();

        if ($siswaList->isEmpty()) {
            $this->command->warn('No students found. Please seed users first.');
            return;
        }

        // Get a guru to be the recorder
        $guru = User::where('role', 'guru')->first();

        // Generate attendance for the last 30 days
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();

        $this->command->info('Generating attendance data...');
        $progressBar = $this->command->getOutput()->createProgressBar($siswaList->count());

        foreach ($siswaList as $siswa) {
            $currentDate = $startDate->copy();

            while ($currentDate->lte($endDate)) {
                // Skip weekends
                if ($currentDate->isWeekend()) {
                    $currentDate->addDay();
                    continue;
                }

                // Random attendance status (90% hadir, 5% izin, 3% sakit, 2% alpa)
                $rand = rand(1, 100);
                if ($rand <= 90) {
                    $status = 'hadir';
                    $keterangan = null;
                } elseif ($rand <= 95) {
                    $status = 'izin';
                    $keterangan = 'Keperluan keluarga';
                } elseif ($rand <= 98) {
                    $status = 'sakit';
                    $keterangan = 'Demam';
                } else {
                    $status = 'alpa';
                    $keterangan = null;
                }

                Absensi::create([
                    'siswa_id' => $siswa->id,
                    'kelas_id' => $siswa->kelas_id,
                    'tanggal' => $currentDate->format('Y-m-d'),
                    'status' => $status,
                    'keterangan' => $keterangan,
                    'recorded_by' => $guru ? $guru->id : null,
                ]);

                $currentDate->addDay();
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->command->newLine();
        $this->command->info('Attendance data seeded successfully!');
    }
}
