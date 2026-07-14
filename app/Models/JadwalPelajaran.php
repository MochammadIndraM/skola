<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'kelas_id',
        'mapel_id',
        'guru_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
    ];

    // ─── Relationships ─────────────────────────────

    /**
     * Kelas for this schedule entry.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Mata pelajaran for this schedule entry.
     */
    public function mapel()
    {
        return $this->belongsTo(MataPelajaran::class, 'mapel_id');
    }

    /**
     * Guru teaching this schedule entry.
     */
    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // ─── Accessors ─────────────────────────────────

    public function getHariLabelAttribute(): string
    {
        return ucfirst($this->hari);
    }

    public function getWaktuAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }
}
