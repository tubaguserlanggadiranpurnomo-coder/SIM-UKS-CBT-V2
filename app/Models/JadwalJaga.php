<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class JadwalJaga extends Model
{
    protected $table = 'jadwal_jaga';

    protected $fillable = ['anggota_pmr_id', 'hari', 'jam_jaga'];

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];

    public const JAM = ['07.00 - 10.00', '10.00 - 12.30', '12.30 - 15.00', '15.00 - 16.30'];

    public function anggotaPmr(): BelongsTo
    {
        return $this->belongsTo(AnggotaPmr::class);
    }

    /**
     * Memeriksa apakah jadwal jaga ini aktif pada hari & jam sekarang (WIB).
     */
    public function isAktifSekarang(?Carbon $waktu = null): bool
    {
        $now = ($waktu ?? now())->copy()->timezone('Asia/Jakarta');

        $mapHari = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $hariIni = $mapHari[$now->dayOfWeekIso];

        if (mb_strtolower(trim($this->hari)) !== mb_strtolower($hariIni)) {
            return false;
        }

        if (! preg_match('/(\d{1,2})[:.](\d{2})\s*[-–]\s*(\d{1,2})[:.](\d{2})/', (string) $this->jam_jaga, $match)) {
            return false;
        }

        $mulai = $now->copy()->setTime((int) $match[1], (int) $match[2], 0);
        $selesai = $now->copy()->setTime((int) $match[3], (int) $match[4], 0);

        return $now->betweenIncluded($mulai, $selesai);
    }
}