<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',
        'nis',
        'phone',
        'address',
        'kelas_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // ─── Role Helpers ──────────────────────────────

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin']);
    }

    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isKepalaSekolah(): bool
    {
        return $this->role === 'kepala_sekolah';
    }

    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    /**
     * Check if user has management access (can manage data master).
     */
    public function canManage(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'kepala_sekolah']);
    }

    // ─── Relationships ─────────────────────────────

    /**
     * Kelas the student belongs to.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Kelas where this guru is wali kelas.
     */
    public function kelasWali()
    {
        return $this->hasOne(Kelas::class, 'wali_kelas_id');
    }

    /**
     * Jadwal pelajaran taught by this guru.
     */
    public function jadwal()
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id');
    }

    /**
     * Nilai records for this siswa.
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    /**
     * Absensi records for this siswa.
     */
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    // ─── Scopes ────────────────────────────────────

    public function scopeRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('nip', 'like', "%{$search}%")
              ->orWhere('nis', 'like', "%{$search}%");
        });
    }

    // ─── Accessors ─────────────────────────────────

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superadmin' => 'Super Admin',
            'admin' => 'Admin',
            'guru' => 'Guru',
            'staff' => 'Staff',
            'kepala_sekolah' => 'Kepala Sekolah',
            'siswa' => 'Siswa',
            default => ucfirst($this->role),
        };
    }
}
