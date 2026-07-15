<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;

    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'nama',
        'kode',
        'deskripsi',
    ];

    // ─── Relationships ─────────────────────────────

    /**
     * Jadwal pelajaran for this mata pelajaran.
     */
    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class, 'mapel_id');
    }

    /**
     * Nilai records for this mata pelajaran.
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'mapel_id');
    }

    // ─── Accessors ─────────────────────────────────

    /**
     * Accessor for nama_mapel (alias for nama).
     */
    public function getNamaMapelAttribute(): string
    {
        return $this->nama;
    }

    /**
     * Accessor for kode_mapel (alias for kode).
     */
    public function getKodeMapelAttribute(): string
    {
        return $this->kode;
    }
}
