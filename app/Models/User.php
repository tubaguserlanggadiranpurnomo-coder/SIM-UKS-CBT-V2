<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PETUGAS = 'petugas';

    public const ROLE_SISWA = 'siswa';

    public const ROLES = [self::ROLE_ADMIN, self::ROLE_PETUGAS, self::ROLE_SISWA];

    protected $fillable = ['name', 'email', 'password', 'role', 'no_hp'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /* ===================== RELASI ===================== */

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }

    /**
     * Riwayat kunjungan yang divalidasi / diperiksa oleh petugas ini.
     * Hanya relevan untuk role admin & petugas (fitur khusus).
     */
    public function kunjunganDiperiksa(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'petugas_id');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class);
    }

    public function pesertaAgenda(): HasMany
    {
        return $this->hasMany(PesertaAgenda::class);
    }

    public function agenda(): BelongsToMany
    {
        return $this->belongsToMany(AgendaKegiatan::class, 'peserta_agenda', 'user_id', 'agenda_id')
            ->withPivot('status_kehadiran')
            ->withTimestamps();
    }

    /* ===================== HELPER ===================== */

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role === self::ROLE_PETUGAS;
    }

    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    public function isStaff(): bool
    {
        if (in_array($this->role, [self::ROLE_ADMIN, self::ROLE_PETUGAS], true)) {
            return true;
        }

        return $this->isPiketHariIni() && session('role_mode') === 'petugas';
    }

    /**
     * Memeriksa apakah user merupakan siswa yang sudah resmi diterima di PMR.
     */
    public function isAnggotaPmr(): bool
    {
        if (! $this->isSiswa()) {
            return false;
        }

        if ($this->relationLoaded('siswa')) {
            $siswa = $this->siswa;
            if (! $siswa) {
                return false;
            }

            if ($siswa->relationLoaded('anggotaPmr')) {
                return $siswa->anggotaPmr !== null;
            }

            return $siswa->anggotaPmr()->exists();
        }

        return $this->siswa()->whereHas('anggotaPmr')->exists();
    }

    /**
     * Memeriksa apakah user dapat bertindak sebagai Petugas UKS.
     */
    public function canActAsPetugas(): bool
    {
        return $this->isPetugas() || $this->isAdmin() || $this->isPiketHariIni();
    }

    public function dashboardRoute(): string
    {
        if ($this->isAdmin() || $this->isPetugas()) {
            return 'petugas.dashboard';
        }

        if ($this->isPiketHariIni() && session('role_mode') === 'petugas') {
            return 'petugas.dashboard';
        }

        return 'siswa.dashboard';
    }

    public function getInisialAttribute(): string
    {
        return collect(explode(' ', $this->name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    }
    public function isPiketHariIni(): bool
    {
        if (in_array($this->role, [self::ROLE_ADMIN, self::ROLE_PETUGAS], true)) {
            return true;
        }

        if (! $this->isSiswa()) {
            return false;
        }

        $anggotaPmr = $this->siswa?->anggotaPmr;
        if (! $anggotaPmr) {
            return false;
        }

        $mapHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $hariIni = $mapHari[now('Asia/Jakarta')->dayOfWeekIso];

        if ($anggotaPmr->relationLoaded('jadwalJaga')) {
            return $anggotaPmr->jadwalJaga->contains(
                fn ($jadwal) => mb_strtolower($jadwal->hari) === mb_strtolower($hariIni)
            );
        }

        return $anggotaPmr->jadwalJaga()
            ->whereRaw('LOWER(hari) = ?', [mb_strtolower($hariIni)])
            ->exists();
    }
}
