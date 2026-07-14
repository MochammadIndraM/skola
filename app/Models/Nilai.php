<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'kelas_id',
        'jenis',
        'semester',
        'tahun_ajaran',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
    ];

    // ─── Relationships ─────────────────────────────

    /**
     * Siswa who received this score.
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    /**
     * Mata pelajaran this score is for.
     */
    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    /**
     * Kelas context for this score.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
