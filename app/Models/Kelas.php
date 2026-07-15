<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama',
        'tingkat',
        'tahun_ajaran',
        'wali_kelas_id',
    ];

    // ─── Relationships ─────────────────────────────

    /**
     * Students in this class.
     */
    public function siswa()
    {
        return $this->hasMany(User::class, 'kelas_id');
    }

    /**
     * Wali kelas (homeroom teacher).
     */
    public function waliKelas()
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    /**
     * Jadwal pelajaran for this class.
     */
    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class);
    }

    /**
     * Nilai records for students in this class.
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    // ─── Accessors ─────────────────────────────────

    /**
     * Accessor for nama_kelas (alias for nama).
     */
    public function getNamaKelasAttribute(): string
    {
        return $this->nama;
    }

    /**
     * Full display name: "X-A (2025/2026)"
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->nama} ({$this->tahun_ajaran})";
    }
}
