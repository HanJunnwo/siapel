<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'no_hp',
        'nip',
        'nim_nisn',
        'nomor_kontrak',
        'posisi_ahli',
        'asal_sekolah',
        'instansi_asal',
        'bidang',
        'role',
        'tipe_user',
        'tanggal_mulai_magang',
        'tanggal_selesai_magang',
        'password',
        'face_photo_path',
        'face_registered_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'      => 'datetime',
            'password'               => 'hashed',
            'tanggal_mulai_magang'   => 'date',
            'tanggal_selesai_magang' => 'date',
            'face_registered_at'     => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // ─── Helper Methods ──────────────────────────────────────────────────────

    public function isPegawai(): bool
    {
        return $this->tipe_user === 'pegawai';
    }

    public function isPemagang(): bool
    {
        return $this->tipe_user === 'pemagang';
    }

    public function isAhliBidang(): bool
    {
        return $this->tipe_user === 'ahli_bidang';
    }

    public function hasContractPeriod(): bool
    {
        return in_array($this->tipe_user, ['pemagang', 'ahli_bidang']);
    }

    public function getTipeUserLabelAttribute(): string
    {
        return match($this->tipe_user) {
            'pegawai'     => 'Pegawai ASN',
            'pemagang'    => 'Pemagang',
            'ahli_bidang' => 'Ahli Bidang',
            default       => ucfirst($this->tipe_user ?? 'User'),
        };
    }

    public function getIdentifierAttribute(): ?string
    {
        return match($this->tipe_user) {
            'pegawai'     => $this->nip,
            'pemagang'    => $this->nim_nisn,
            'ahli_bidang' => $this->nomor_kontrak ?? $this->nim_nisn,
            default       => $this->nip ?? $this->nim_nisn ?? '-',
        };
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasFaceRegistered(): bool
    {
        return !empty($this->face_photo_path);
    }

    /**
     * Cek apakah masa magang / kontrak belum dimulai (tanggal mulai di masa depan).
     */
    public function isMagangBelumMulai(): bool
    {
        if (!$this->hasContractPeriod() || !$this->tanggal_mulai_magang) {
            return false;
        }
        return $this->tanggal_mulai_magang->gt(Carbon::today('Asia/Jakarta'));
    }

    /**
     * Cek apakah masa magang / kontrak sudah selesai.
     */
    public function isMagangSelesai(): bool
    {
        if (!$this->hasContractPeriod() || !$this->tanggal_selesai_magang) {
            return false;
        }
        return $this->tanggal_selesai_magang->lt(Carbon::today('Asia/Jakarta'));
    }

    /**
     * Cek apakah masa magang / kontrak sedang aktif berjalan hari ini.
     */
    public function isMagangAktif(): bool
    {
        if (!$this->hasContractPeriod()) {
            return true;
        }
        $today = Carbon::today('Asia/Jakarta');
        if ($this->tanggal_mulai_magang && $this->tanggal_mulai_magang->gt($today)) {
            return false;
        }
        if ($this->tanggal_selesai_magang && $this->tanggal_selesai_magang->lt($today)) {
            return false;
        }
        return true;
    }

    /**
     * Hitung sisa hari magang / masa kontrak (hari kalender).
     */
    public function sisaHariMagang(): ?int
    {
        if (!$this->hasContractPeriod() || !$this->tanggal_selesai_magang) {
            return null;
        }

        $today   = Carbon::today('Asia/Jakarta');
        $selesai = $this->tanggal_selesai_magang;

        if ($selesai->lt($today)) {
            return 0;
        }

        return $today->diffInDays($selesai);
    }

    /**
     * Ambil absensi user hari ini.
     */
    public function attendancesToday()
    {
        return $this->attendances()
            ->whereDate('tanggal', Carbon::today('Asia/Jakarta'))
            ->get();
    }
}
