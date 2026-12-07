<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CekKesehatan extends Model
{
    protected $table = 'cek_kesehatan';

    public const STATUS_MENUNGGU = 'Menunggu Pemeriksaan';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS = [
        self::STATUS_MENUNGGU,
        self::STATUS_SELESAI,
    ];

    public const STATUS_KESEHATAN = [
        'Sehat',
        'Perlu Pemantauan',
        'Rujuk',
    ];

    public const STATUS_COLOR = [
        self::STATUS_MENUNGGU => 'amber',
        self::STATUS_SELESAI => 'emerald',
    ];

    public const STATUS_KESEHATAN_COLOR = [
        'Sehat' => 'emerald',
        'Perlu Pemantauan' => 'amber',
        'Rujuk' => 'rose',
    ];

    protected $fillable = [
        'user_id',
        'petugas_id',
        'tanggal_periksa',
        'keperluan',
        'tinggi_badan',
        'berat_badan',
        'lingkar_perut',
        'lingkar_lengan',
        'imt',
        'kategori_gizi',
        'status_kesehatan',
        'catatan_petugas',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_periksa' => 'datetime',
            'tinggi_badan' => 'float',
            'berat_badan' => 'float',
            'lingkar_perut' => 'float',
            'lingkar_lengan' => 'float',
            'imt' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLOR[$this->status] ?? 'slate';
    }

    public function getStatusKesehatanColorAttribute(): string
    {
        return self::STATUS_KESEHATAN_COLOR[$this->status_kesehatan] ?? 'slate';
    }

    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    /**
     * Hitung IMT dan kategori gizi dari tinggi (cm) & berat (kg).
     *
     * @return array{imt: float|null, kategori_gizi: string|null}
     */
    public static function hitungImt(?float $tinggiCm, ?float $beratKg): array
    {
        if (! $tinggiCm || ! $beratKg || $tinggiCm <= 0 || $beratKg <= 0) {
            return ['imt' => null, 'kategori_gizi' => null];
        }

        $tinggiM = $tinggiCm / 100;
        $imt = round($beratKg / ($tinggiM * $tinggiM), 2);

        $kategori = match (true) {
            $imt < 18.5 => 'Kurus',
            $imt < 25.0 => 'Normal',
            $imt < 30.0 => 'Gemuk',
            default => 'Obesitas',
        };

        return ['imt' => $imt, 'kategori_gizi' => $kategori];
    }
}
