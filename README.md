# SKOLA - Sistem Kelola Operasional & Layanan Akademik

Sistem informasi manajemen sekolah berbasis web menggunakan Laravel 10 dan Tailwind CSS.

## Fitur

### ✅ Sudah Tersedia

1. **Autentikasi & Otorisasi**
   - Multi-role: Superadmin, Admin, Kepala Sekolah, Guru, Staff, Siswa
   - Role-based access control untuk setiap fitur

2. **Dashboard**
   - Statistik pengguna
   - Grafik dan chart
   - Quick actions
   - Aktivitas terkini
   - Jadwal hari ini

3. **Manajemen User**
   - CRUD pengguna untuk semua role
   - Filter dan pencarian
   - Status aktif/nonaktif

4. **Manajemen Kelas**
   - CRUD kelas
   - Assign wali kelas
   - Tingkat dan tahun ajaran

5. **Manajemen Mata Pelajaran**
   - CRUD mata pelajaran
   - Kode dan deskripsi mapel

6. **Akademik - Jadwal Pelajaran** ⭐
   - Siswa dapat melihat jadwal pelajaran sesuai kelasnya
   - Tampilan per hari (Senin - Jumat)
   - Informasi lengkap: Mata pelajaran, Guru pengajar, Ruangan, Waktu
   - Color-coded per hari untuk memudahkan navigasi
   - Auto-check apakah siswa sudah terdaftar di kelas

7. **Absensi Siswa** ⭐ NEW
   - Input absensi harian per kelas
   - 4 status: Hadir, Izin, Sakit, Alpa
   - Statistik kehadiran real-time
   - Filter berdasarkan tanggal, kelas, dan status
   - Rekap kehadiran per siswa (bulanan)
   - Quick actions untuk input cepat
   - Role-based access (Guru, Admin, Siswa)

### 🚧 Dalam Pengembangan

- Manajemen Jadwal Pelajaran (CRUD untuk admin/guru)
- Manajemen nilai
- Tagihan SPP
- Riwayat transaksi
- Monitoring Smart Gate
- Pengaturan sistem
- Export rekap absensi (PDF/Excel)
- Notifikasi untuk orang tua

## Teknologi

- **Backend**: Laravel 10
- **Frontend**: Blade Templates + Tailwind CSS
- **Database**: MySQL
- **Icons**: Font Awesome 6

## Instalasi

1. Clone repository
```bash
git clone [repository-url]
cd skola
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skola
DB_USERNAME=root
DB_PASSWORD=
```

5. Migrate dan seed database
```bash
php artisan migrate:fresh --seed
```

6. Build assets
```bash
npm run dev
```

7. Jalankan server
```bash
php artisan serve
```

## Default Login

### Superadmin
- Email: `superadmin@skola.id`
- Password: `password`

### Admin
- Email: `admin@skola.id`
- Password: `password`

### Kepala Sekolah
- Email: `kepsek@skola.id`
- Password: `password`

### Guru (Contoh)
- Email: `budi.santoso@skola.id`
- Password: `password`

### Siswa (Contoh)
- Email: `aisyah.putri@siswa.skola.id`
- Password: `password`

## Struktur Database

- **users**: Data pengguna (semua role)
- **kelas**: Data kelas
- **mata_pelajaran**: Data mata pelajaran
- **jadwal_pelajaran**: Jadwal mengajar
- **nilai**: Data nilai siswa
- **absensi**: Data kehadiran siswa
- **personal_access_tokens**: Token API (Laravel Sanctum)
- **password_reset_tokens**: Token reset password
- **failed_jobs**: Queue failed jobs

## Role dan Permissions

| Fitur | Superadmin | Admin | Kepala Sekolah | Guru | Staff | Siswa |
|-------|------------|-------|----------------|------|-------|-------|
| Dashboard | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Manajemen User | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ |
| Manajemen Kelas | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ |
| Manajemen Mata Pelajaran | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ |
| Lihat Jadwal Pelajaran | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| Kelola Jadwal | 🚧 | 🚧 | 🚧 | ❌ | ❌ | ❌ |
| Input Absensi | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Lihat Semua Absensi | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Rekap Absensi Pribadi | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ |
| Rekap Absensi Siswa | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Manajemen Nilai | 🚧 | 🚧 | 🚧 | 🚧 | ❌ | ❌ |
| Tagihan SPP | 🚧 | 🚧 | 🚧 | ❌ | 🚧 | ❌ |

## License

Open-sourced software under [MIT license](https://opensource.org/licenses/MIT).
