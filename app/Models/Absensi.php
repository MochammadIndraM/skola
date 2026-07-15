<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'siswa_id',
        'kelas_id',
        'jadwal_id',
        'tanggal',
        'status',
        'keterangan',
        'recorded_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // ─── Relationships ─────────────────────────────

    /**
     * Siswa yang diabsen.
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    /**
     * Kelas.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Jadwal pelajaran (opsional).
     */
    public function jadwal()
    {
        return $this->belongsTo(JadwalPelajaran::class, 'jadwal_id');
    }

    /**
     * User yang menginput absensi.
     */
    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // ─── Scopes ────────────────────────────────────

    public function scopeTanggal($query, $tanggal)
    {
        return $query->whereDate('tanggal', $tanggal);
    }

    public function scopeKelas($query, $kelasId)
    {
        return $query->where('kelas_id', $kelasId);
    }

    public function scopeBulan($query, $bulan, $tahun)
    {
        return $query->whereYear('tanggal', $tahun)
                     ->whereMonth('tanggal', $bulan);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // ─── Accessors ─────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alpa' => 'Alpa',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'green',
            'izin' => 'blue',
            'sakit' => 'yellow',
            'alpa' => 'red',
            default => 'gray',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'bg-green-50 text-green-600 border-green-200',
            'izin' => 'bg-blue-50 text-blue-600 border-blue-200',
            'sakit' => 'bg-yellow-50 text-yellow-600 border-yellow-200',
            'alpa' => 'bg-red-50 text-red-600 border-red-200',
            default => 'bg-gray-50 text-gray-600 border-gray-200',
        };
    }
}
