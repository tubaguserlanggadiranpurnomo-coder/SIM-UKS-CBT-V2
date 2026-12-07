<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPemberianObat extends Model
{
    protected $table = 'detail_pemberian_obat';

    protected $fillable = ['kunjungan_id', 'obat_id', 'jumlah'];

    protected static function booted(): void
    {
        static::created(function (DetailPemberianObat $detail) {
            TransaksiObat::create([
                'obat_id' => $detail->obat_id,
                'jenis_transaksi' => 'keluar',
                'jumlah' => $detail->jumlah,
                'tanggal' => now()->toDateString(),
                'keterangan' => "Pemberian obat kunjungan #{$detail->kunjungan_id}",
            ]);
        });

        static::deleted(function (DetailPemberianObat $detail) {
            TransaksiObat::create([
                'obat_id' => $detail->obat_id,
                'jenis_transaksi' => 'masuk',
                'jumlah' => $detail->jumlah,
                'tanggal' => now()->toDateString(),
                'keterangan' => "Retur/pembatalan obat kunjungan #{$detail->kunjungan_id}",
            ]);
        });
    }

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }
}
