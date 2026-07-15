# Testing Guide - Fitur Absensi

## Overview
Fitur absensi memungkinkan guru, admin, dan staff untuk mencatat kehadiran siswa serta siswa untuk melihat rekap kehadiran mereka.

## Persiapan

1. Pastikan database sudah di-migrate dan di-seed:
```bash
php artisan migrate:fresh --seed
```

2. Clear cache:
```bash
php artisan optimize:clear
```

3. Jalankan server:
```bash
php artisan serve
```

## Akun Testing

### Admin/Kepala Sekolah
- **Email**: `admin@skola.id` atau `kepsek@skola.id`
- **Password**: `password`
- **Akses**: Lihat semua absensi, input absensi untuk semua kelas

### Guru
- **Email**: `budi.santoso@skola.id`
- **Password**: `password`
- **Akses**: Lihat dan input absensi untuk kelas yang diajar

### Siswa
- **Email**: `aisyah.putri@siswa.skola.id`
- **Password**: `password`
- **Akses**: Lihat rekap absensi pribadi

## Fitur-Fitur

### 1. Data Absensi (index)
**URL**: `/absensi`
**Akses**: Admin, Guru, Staff, Kepala Sekolah

**Fitur**:
- ✅ Statistik kehadiran (Total, Hadir, Izin, Sakit, Alpa)
- ✅ Filter berdasarkan tanggal
- ✅ Filter berdasarkan kelas
- ✅ Filter berdasarkan status
- ✅ Tabel data absensi dengan informasi lengkap
- ✅ Pagination

**Cara Test**:
1. Login sebagai admin/guru
2. Klik menu **"Absensi"** di sidebar
3. Verifikasi statistik cards muncul dengan benar
4. Test filter:
   - Ubah tanggal
   - Pilih kelas
   - Pilih status
   - Klik tombol "Filter"
5. Verifikasi data ditampilkan sesuai filter

### 2. Input Absensi (create/store)
**URL**: `/absensi/input`
**Akses**: Admin, Guru, Staff, Kepala Sekolah

**Fitur**:
- ✅ Pilih kelas dan tanggal
- ✅ Form absensi untuk semua siswa di kelas
- ✅ Radio button untuk status (Hadir, Izin, Sakit, Alpa)
- ✅ Field keterangan opsional
- ✅ Quick action: "Semua Hadir" dan "Semua Alpa"
- ✅ Update atau create absensi
- ✅ Validasi input

**Cara Test**:
1. Login sebagai admin/guru
2. Klik tombol **"Input Absensi"** di halaman absensi
3. Pilih kelas dan tanggal
4. Klik **"Tampilkan Form"**
5. Verifikasi:
   - Semua siswa muncul dengan NIS dan nama
   - Radio button berfungsi
   - Field keterangan bisa diisi
6. Test quick actions:
   - Klik "Semua Hadir" → semua radio button Hadir tercentang
   - Klik "Semua Alpa" → semua radio button Alpa tercentang
7. Isi beberapa absensi dengan status berbeda
8. Klik **"Simpan Absensi"**
9. Verifikasi redirect ke halaman index dengan pesan sukses

### 3. Rekap Absensi (rekap)
**URL**: `/absensi/rekap`
**Akses**: Semua role (Siswa hanya lihat data sendiri)

#### Untuk Siswa:
**Fitur**:
- ✅ Statistik kehadiran pribadi (Total, Hadir, Izin, Sakit, Alpa, Persentase)
- ✅ Filter bulan dan tahun
- ✅ Tabel riwayat absensi per hari
- ✅ Info tanggal dan hari

**Cara Test**:
1. Login sebagai siswa (`aisyah.putri@siswa.skola.id`)
2. Klik menu **"Rekap Absensi"** di sidebar
3. Verifikasi:
   - Statistik cards muncul
   - Data rekap bulan ini ditampilkan
4. Test filter bulan/tahun
5. Verifikasi tabel menampilkan detail per hari

#### Untuk Admin/Guru:
**Fitur**:
- ✅ Pilih siswa untuk melihat rekap
- ✅ Filter bulan dan tahun
- ✅ Statistik lengkap per siswa
- ✅ Tabel riwayat lengkap

**Cara Test**:
1. Login sebagai admin/guru
2. Akses via menu **"Absensi"** > klik **"Rekap Absensi"** (atau URL langsung)
3. Pilih siswa dari dropdown
4. Pilih bulan dan tahun
5. Klik **"Tampilkan"**
6. Verifikasi data rekap siswa yang dipilih muncul

## Status Absensi

| Status | Warna | Keterangan |
|--------|-------|------------|
| Hadir | Hijau | Siswa hadir tepat waktu |
| Izin | Biru | Siswa tidak hadir dengan pemberitahuan |
| Sakit | Kuning | Siswa sakit dengan/tanpa surat keterangan |
| Alpa | Merah | Siswa tidak hadir tanpa keterangan |

## Data Seeder

Database seeder otomatis membuat:
- ✅ Absensi untuk 30 hari terakhir
- ✅ Semua siswa yang punya kelas
- ✅ Skip weekend (Sabtu & Minggu)
- ✅ Distribusi status: 90% Hadir, 5% Izin, 3% Sakit, 2% Alpa
- ✅ Total: ~800 records absensi

## Routes Information

| Route | Method | URL | Name | Access |
|-------|--------|-----|------|--------|
| Index | GET | /absensi | absensi.index | Admin, Guru, Staff, Kepala Sekolah |
| Create | GET | /absensi/input | absensi.create | Admin, Guru, Staff, Kepala Sekolah |
| Store | POST | /absensi/input | absensi.store | Admin, Guru, Staff, Kepala Sekolah |
| Rekap | GET | /absensi/rekap | absensi.rekap | Semua Role |

## Validasi & Business Rules

### Input Absensi:
1. ✅ Kelas harus dipilih
2. ✅ Tanggal harus valid
3. ✅ Status harus salah satu: hadir, izin, sakit, alpa
4. ✅ Keterangan maksimal 500 karakter
5. ✅ Guru hanya bisa input untuk kelas yang diajar
6. ✅ Absensi bisa di-update jika sudah ada

### Rekap:
1. ✅ Siswa hanya bisa lihat rekap sendiri
2. ✅ Admin/Guru bisa lihat rekap semua siswa
3. ✅ Guru hanya bisa lihat siswa di kelas yang diajar
4. ✅ Filter bulan dan tahun required

## Expected Results

### Index Page:
- Statistics cards dengan jumlah yang akurat
- Tabel data absensi terfilter dengan benar
- Pagination berfungsi
- Filter bekerja sesuai parameter

### Input Page:
- Form hanya muncul setelah kelas dipilih
- Semua siswa di kelas ditampilkan
- Radio buttons berfungsi
- Quick actions berfungsi
- Save berhasil dan redirect dengan pesan sukses

### Rekap Page:
- Siswa: Otomatis tampil data sendiri
- Admin/Guru: Bisa pilih siswa
- Statistics akurat
- Tabel detail lengkap

## Troubleshooting

### Masalah: Menu tidak muncul
**Solusi**: Pastikan role user sesuai (Siswa lihat menu berbeda dengan Guru/Admin)

### Masalah: Data tidak muncul
**Solusi**: 
```bash
php artisan migrate:fresh --seed
```

### Masalah: Error 500 saat input
**Solusi**: Check apakah kelas punya siswa

### Masalah: Statistik salah
**Solusi**: Clear cache
```bash
php artisan view:clear
php artisan cache:clear
```

## Status Testing

✅ **PASSED** - Semua fitur berfungsi dengan baik
- Migration berhasil
- Seeder berhasil (800+ records)
- Routes terdaftar
- Controllers berfungsi
- Views responsive dan menarik
- Validasi bekerja
- Role-based access control berfungsi
- Filter dan search berfungsi

## Notes

- Seeder membuat data untuk 30 hari terakhir (skip weekend)
- Distribusi status realistis: mayoritas hadir
- Persentase kehadiran dihitung otomatis
- Absensi bisa di-update/overwrite untuk tanggal yang sama
- Guru yang input absensi tercatat di field `recorded_by`

## Integrasi dengan Fitur Lain

- ✅ Terintegrasi dengan **User Management** (Siswa, Guru)
- ✅ Terintegrasi dengan **Kelas Management**
- ⚠️ Belum terintegrasi dengan **Jadwal Pelajaran** (opsional)
- ⚠️ Belum ada notifikasi otomatis (future enhancement)
- ⚠️ Belum ada export/print rekap (future enhancement)

## Future Enhancements

1. 📊 Export rekap ke PDF/Excel
2. 📱 Notifikasi untuk orang tua
3. 📈 Dashboard analytics kehadiran
4. 🔔 Alert untuk siswa dengan tingkat kehadiran rendah
5. 📝 Surat izin digital
6. 📸 QR Code attendance
7. 🔗 Integrasi dengan jadwal pelajaran
8. 📊 Report bulanan otomatis
