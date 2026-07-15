# Testing Guide - Fitur Jadwal Pelajaran

## Persiapan

1. Pastikan database sudah di-migrate dan di-seed:
```bash
php artisan migrate:fresh --seed
```

2. Clear semua cache:
```bash
php artisan optimize:clear
```

3. Jalankan server:
```bash
php artisan serve
```

## Akun Testing

### Siswa
- **Email**: `aisyah.putri@siswa.skola.id`
- **Password**: `password`
- **Expected**: Melihat jadwal kelas X-A

### Guru
- **Email**: `budi.santoso@skola.id`
- **Password**: `password`
- **Expected**: Melihat jadwal mengajar sendiri

### Admin
- **Email**: `admin@skola.id`
- **Password**: `password`
- **Expected**: Melihat semua jadwal pelajaran

### Kepala Sekolah
- **Email**: `kepsek@skola.id`
- **Password**: `password`
- **Expected**: Melihat semua jadwal pelajaran

## Langkah Testing

### Test 1: Login Sebagai Siswa
1. Buka browser: `http://localhost:8000`
2. Login dengan email `aisyah.putri@siswa.skola.id` dan password `password`
3. Klik menu **"Jadwal Pelajaran"** di sidebar (bagian AKADEMIK)
4. Verifikasi:
   - ✅ Halaman jadwal terbuka
   - ✅ Judul menampilkan "Kelas X-A"
   - ✅ Jadwal terkelompok per hari (Senin - Jumat)
   - ✅ Setiap jadwal menampilkan:
     - Nama mata pelajaran
     - Kode mata pelajaran
     - Nama guru
     - Ruangan
     - Jam mulai - Jam selesai
   - ✅ Warna berbeda untuk setiap hari

### Test 2: Login Sebagai Guru
1. Logout dari akun siswa
2. Login dengan email `budi.santoso@skola.id` dan password `password`
3. Klik menu **"Jadwal Pelajaran"** di sidebar
4. Verifikasi:
   - ✅ Halaman jadwal terbuka
   - ✅ Judul menampilkan "Jadwal Mengajar Anda"
   - ✅ Hanya menampilkan jadwal yang diajar oleh guru tersebut
   - ✅ Setiap jadwal menampilkan nama kelas

### Test 3: Login Sebagai Admin/Kepala Sekolah
1. Logout dari akun guru
2. Login dengan email `admin@skola.id` dan password `password`
3. Klik menu **"Jadwal Pelajaran"** di sidebar
4. Verifikasi:
   - ✅ Halaman jadwal terbuka
   - ✅ Judul menampilkan "Semua Jadwal Pelajaran"
   - ✅ Menampilkan semua jadwal dari semua kelas
   - ✅ Setiap jadwal menampilkan nama kelas

### Test 4: Navigation & UI
1. Test dengan berbagai role
2. Verifikasi:
   - ✅ Menu "Jadwal Pelajaran" highlight saat aktif
   - ✅ Sidebar tetap berfungsi dengan baik
   - ✅ Responsive di berbagai ukuran layar
   - ✅ Icon dan styling tampil dengan benar
   - ✅ Tidak ada error di console browser

### Test 5: Edge Cases
1. Login sebagai siswa yang belum punya kelas (jika ada)
   - ✅ Menampilkan pesan: "Anda belum terdaftar di kelas manapun"

2. Login sebagai guru yang belum punya jadwal mengajar (jika ada)
   - ✅ Menampilkan pesan: "Anda belum memiliki jadwal mengajar"

## Troubleshooting

### Masalah: Menu tidak bisa diklik
**Solusi**: Clear cache
```bash
php artisan optimize:clear
```

### Masalah: Data tidak muncul
**Solusi**: Re-seed database
```bash
php artisan migrate:fresh --seed
```

### Masalah: Error 404
**Solusi**: Pastikan route terdaftar
```bash
php artisan route:list --name=akademik
```

### Masalah: Styling tidak tampil
**Solusi**: Clear view cache
```bash
php artisan view:clear
```

## Route Information

- **URL**: `/akademik/jadwal`
- **Name**: `akademik.jadwal`
- **Method**: `GET`
- **Controller**: `AkademikController@jadwal`
- **Middleware**: `auth`

## Expected Results

### Siswa
- Melihat jadwal pelajaran sesuai kelas mereka
- 22-30 jadwal per kelas (4-6 slot per hari x 5 hari)
- Informasi lengkap: Mapel, Guru, Ruangan, Waktu

### Guru
- Melihat jadwal mengajar mereka sendiri
- Bervariasi tergantung berapa kelas yang diajar
- Informasi tambahan: Nama Kelas

### Admin/Kepala Sekolah
- Melihat semua jadwal dari semua kelas
- Total 157 jadwal (untuk 6 kelas)
- Informasi tambahan: Nama Kelas

## Status

✅ **PASSED** - Semua fitur berfungsi dengan baik
- Route terdaftar dengan benar
- Controller berfungsi untuk semua role
- View menampilkan data dengan benar
- Styling responsive dan menarik
- No syntax errors
- No runtime errors

## Notes

- Database seeder otomatis membuat 157 jadwal untuk 6 kelas
- Setiap kelas memiliki 4-6 slot pelajaran per hari
- Jadwal tersebar dari Senin - Jumat
- Setiap jadwal memiliki guru dan mata pelajaran yang berbeda
