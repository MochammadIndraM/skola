<?php

namespace Database\Seeders;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // ─── 1. SUPERADMIN, ADMIN, KEPALA SEKOLAH ──────

        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@skola.id',
            'password' => $password,
            'role' => 'superadmin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'admin@skola.id',
            'password' => $password,
            'role' => 'admin',
            'nip' => '198501012010011001',
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'admin2@skola.id',
            'password' => $password,
            'role' => 'admin',
            'nip' => '198602152011012002',
            'phone' => '081234567891',
            'address' => 'Jl. Sudirman No. 25, Jakarta',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Dr. Hasan Basri, M.Pd.',
            'email' => 'kepsek@skola.id',
            'password' => $password,
            'role' => 'kepala_sekolah',
            'nip' => '197001011995031001',
            'phone' => '081234567892',
            'address' => 'Jl. Gatot Subroto No. 5, Jakarta',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // ─── 2. GURU (10 orang) ───────────────────────

        $guruData = [
            ['name' => 'Budi Santoso, S.Pd.', 'email' => 'budi.santoso@skola.id', 'nip' => '198003152005011001'],
            ['name' => 'Dewi Lestari, S.Pd.', 'email' => 'dewi.lestari@skola.id', 'nip' => '198105202006012002'],
            ['name' => 'Eko Prasetyo, M.Pd.', 'email' => 'eko.prasetyo@skola.id', 'nip' => '197908102004011003'],
            ['name' => 'Fitriani, S.Pd.', 'email' => 'fitriani@skola.id', 'nip' => '198210302007012004'],
            ['name' => 'Gunawan Wibowo, S.Pd.', 'email' => 'gunawan.w@skola.id', 'nip' => '198507152008011005'],
            ['name' => 'Hesti Rahayu, S.Pd.', 'email' => 'hesti.rahayu@skola.id', 'nip' => '198612252009012006'],
            ['name' => 'Irfan Hakim, M.Pd.', 'email' => 'irfan.hakim@skola.id', 'nip' => '198404102006011007'],
            ['name' => 'Joko Widodo, S.Pd.', 'email' => 'joko.widodo@skola.id', 'nip' => '198709052010011008'],
            ['name' => 'Kartini Dewi, S.Pd.', 'email' => 'kartini.dewi@skola.id', 'nip' => '198811152011012009'],
            ['name' => 'Lukman Hakim, S.Pd.', 'email' => 'lukman.hakim@skola.id', 'nip' => '198601202007011010'],
        ];

        $guruUsers = [];
        foreach ($guruData as $i => $guru) {
            $guruUsers[] = User::create(array_merge($guru, [
                'password' => $password,
                'role' => 'guru',
                'phone' => '08123456' . str_pad($i + 10, 4, '0', STR_PAD_LEFT),
                'address' => 'Jakarta',
                'email_verified_at' => now(),
                'is_active' => true,
            ]));
        }

        // ─── 3. STAFF (5 orang) ───────────────────────

        $staffData = [
            ['name' => 'Maya Sari', 'email' => 'maya.sari@skola.id', 'nip' => '199001012018011001'],
            ['name' => 'Nugroho Adi', 'email' => 'nugroho.adi@skola.id', 'nip' => '199102152019011002'],
            ['name' => 'Oktavia Putri', 'email' => 'oktavia.putri@skola.id', 'nip' => '199203102018012003'],
            ['name' => 'Putra Pratama', 'email' => 'putra.p@skola.id', 'nip' => '199305202019011004'],
            ['name' => 'Rina Wulandari', 'email' => 'rina.w@skola.id', 'nip' => '199404152018012005'],
        ];

        foreach ($staffData as $i => $staff) {
            User::create(array_merge($staff, [
                'password' => $password,
                'role' => 'staff',
                'phone' => '08123456' . str_pad($i + 20, 4, '0', STR_PAD_LEFT),
                'address' => 'Jakarta',
                'email_verified_at' => now(),
                'is_active' => true,
            ]));
        }

        // ─── 4. KELAS (6 kelas) ──────────────────────

        $kelasData = [
            ['nama' => 'X-A', 'tingkat' => '10'],
            ['nama' => 'X-B', 'tingkat' => '10'],
            ['nama' => 'XI-IPA 1', 'tingkat' => '11'],
            ['nama' => 'XI-IPA 2', 'tingkat' => '11'],
            ['nama' => 'XII-IPA 1', 'tingkat' => '12'],
            ['nama' => 'XII-IPA 2', 'tingkat' => '12'],
        ];

        $kelasModels = [];
        foreach ($kelasData as $i => $kelas) {
            $kelasModels[] = Kelas::create(array_merge($kelas, [
                'tahun_ajaran' => '2025/2026',
                'wali_kelas_id' => $guruUsers[$i]->id,
            ]));
        }

        // ─── 5. MATA PELAJARAN (8 mapel) ──────────────

        $mapelData = [
            ['nama' => 'Matematika', 'kode' => 'MTK', 'deskripsi' => 'Pelajaran Matematika'],
            ['nama' => 'Bahasa Indonesia', 'kode' => 'BIN', 'deskripsi' => 'Pelajaran Bahasa Indonesia'],
            ['nama' => 'Bahasa Inggris', 'kode' => 'BIG', 'deskripsi' => 'Pelajaran Bahasa Inggris'],
            ['nama' => 'Fisika', 'kode' => 'FIS', 'deskripsi' => 'Pelajaran Fisika'],
            ['nama' => 'Kimia', 'kode' => 'KIM', 'deskripsi' => 'Pelajaran Kimia'],
            ['nama' => 'Biologi', 'kode' => 'BIO', 'deskripsi' => 'Pelajaran Biologi'],
            ['nama' => 'Sejarah', 'kode' => 'SJR', 'deskripsi' => 'Pelajaran Sejarah'],
            ['nama' => 'Pendidikan Kewarganegaraan', 'kode' => 'PKN', 'deskripsi' => 'Pelajaran Pendidikan Kewarganegaraan'],
        ];

        $mapelModels = [];
        foreach ($mapelData as $mapel) {
            $mapelModels[] = MataPelajaran::create($mapel);
        }

        // ─── 6. SISWA (30+ siswa, tersebar di 6 kelas) ─

        $namaSiswa = [
            'Aisyah Putri', 'Bayu Aditya', 'Citra Dewi', 'Dani Setiawan', 'Eka Permata',
            'Fajar Nugroho', 'Gita Ananda', 'Hendra Kusuma', 'Indah Sari', 'Jihan Aulia',
            'Kemal Farhan', 'Lina Marlina', 'Muhammad Rizki', 'Nadia Safira', 'Omar Fadillah',
            'Putri Rahayu', 'Qori Aisyah', 'Reza Mahendra', 'Sinta Dewi', 'Taufik Hidayat',
            'Umi Kalsum', 'Vina Melati', 'Wahyu Pratama', 'Xena Valentina', 'Yusuf Habibi',
            'Zahra Amelia', 'Arif Budiman', 'Bella Oktavia', 'Cahya Ramadhan', 'Dinda Permata',
            'Elsa Fitri', 'Farhan Maulana', 'Gina Lestari', 'Hanif Setiawan', 'Ira Wulandari',
            'Jamal Abdillah',
        ];

        $siswaUsers = [];
        foreach ($namaSiswa as $i => $nama) {
            $kelasIndex = $i % count($kelasModels); // Distribute across classes
            $siswaUsers[] = User::create([
                'name' => $nama,
                'email' => strtolower(str_replace(' ', '.', $nama)) . '@siswa.skola.id',
                'password' => $password,
                'role' => 'siswa',
                'nis' => '2025' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'phone' => '08567890' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'address' => 'Jakarta',
                'kelas_id' => $kelasModels[$kelasIndex]->id,
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
        }

        // ─── 7. JADWAL PELAJARAN ──────────────────────

        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
        $jamSlots = [
            ['07:00', '07:45'],
            ['07:45', '08:30'],
            ['08:45', '09:30'],
            ['09:30', '10:15'],
            ['10:30', '11:15'],
            ['11:15', '12:00'],
        ];

        foreach ($kelasModels as $kelas) {
            foreach ($hari as $hariName) {
                // 4-6 slots per day per class
                $slotsForDay = array_slice($jamSlots, 0, rand(4, 6));
                foreach ($slotsForDay as $slot) {
                    $mapel = $mapelModels[array_rand($mapelModels)];
                    $guru = $guruUsers[array_rand($guruUsers)];

                    JadwalPelajaran::create([
                        'kelas_id' => $kelas->id,
                        'mapel_id' => $mapel->id,
                        'guru_id' => $guru->id,
                        'hari' => $hariName,
                        'jam_mulai' => $slot[0],
                        'jam_selesai' => $slot[1],
                        'ruangan' => 'R-' . rand(101, 312),
                    ]);
                }
            }
        }

        // ─── 8. NILAI UTS/UAS SAMPLE ─────────────────

        foreach ($siswaUsers as $siswa) {
            // Each student gets scores for 4-6 random subjects
            $selectedMapels = array_rand($mapelModels, rand(4, min(6, count($mapelModels))));
            if (!is_array($selectedMapels)) {
                $selectedMapels = [$selectedMapels];
            }

            foreach ($selectedMapels as $mapelIdx) {
                $mapel = $mapelModels[$mapelIdx];

                // UTS score
                Nilai::create([
                    'siswa_id' => $siswa->id,
                    'mapel_id' => $mapel->id,
                    'kelas_id' => $siswa->kelas_id,
                    'jenis' => 'UTS',
                    'semester' => '1',
                    'tahun_ajaran' => '2025/2026',
                    'nilai' => rand(6000, 9800) / 100, // 60.00 - 98.00
                ]);

                // UAS score (50% chance)
                if (rand(0, 1)) {
                    Nilai::create([
                        'siswa_id' => $siswa->id,
                        'mapel_id' => $mapel->id,
                        'kelas_id' => $siswa->kelas_id,
                        'jenis' => 'UAS',
                        'semester' => '1',
                        'tahun_ajaran' => '2025/2026',
                        'nilai' => rand(5500, 9900) / 100,
                    ]);
                }
            }
        }

        // ─── 9. ABSENSI SAMPLE DATA ───────────────────

        $this->call([
            AbsensiSeeder::class,
        ]);
    }
}
