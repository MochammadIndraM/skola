<?php

namespace Database\Seeders;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class JadwalPelajaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get sample data
        $kelas = Kelas::first();
        $mapels = MataPelajaran::all();
        $gurus = User::where('role', 'guru')->get();

        if (!$kelas || $mapels->isEmpty() || $gurus->isEmpty()) {
            $this->command->warn('Please seed Kelas, Mata Pelajaran, and Guru data first.');
            return;
        }

        // Sample schedule for a week
        $jadwalData = [
            // Senin
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'senin',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '08:30:00',
                'ruangan' => 'A101',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'senin',
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'A101',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'senin',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '11:45:00',
                'ruangan' => 'A101',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'senin',
                'jam_mulai' => '12:30:00',
                'jam_selesai' => '14:00:00',
                'ruangan' => 'A101',
            ],
            
            // Selasa
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'selasa',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '08:30:00',
                'ruangan' => 'A102',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'selasa',
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'A102',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'selasa',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '11:45:00',
                'ruangan' => 'LAB-1',
            ],
            
            // Rabu
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'rabu',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '08:30:00',
                'ruangan' => 'A101',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'rabu',
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'A101',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'rabu',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '11:45:00',
                'ruangan' => 'A101',
            ],
            
            // Kamis
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'kamis',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '08:30:00',
                'ruangan' => 'A103',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'kamis',
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'A103',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'kamis',
                'jam_mulai' => '10:15:00',
                'jam_selesai' => '11:45:00',
                'ruangan' => 'LAB-2',
            ],
            
            // Jumat
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'jumat',
                'jam_mulai' => '07:00:00',
                'jam_selesai' => '08:30:00',
                'ruangan' => 'A101',
            ],
            [
                'kelas_id' => $kelas->id,
                'mapel_id' => $mapels->random()->id,
                'guru_id' => $gurus->random()->id,
                'hari' => 'jumat',
                'jam_mulai' => '08:30:00',
                'jam_selesai' => '10:00:00',
                'ruangan' => 'A101',
            ],
        ];

        foreach ($jadwalData as $jadwal) {
            JadwalPelajaran::create($jadwal);
        }

        $this->command->info('Jadwal Pelajaran seeded successfully!');
    }
}
