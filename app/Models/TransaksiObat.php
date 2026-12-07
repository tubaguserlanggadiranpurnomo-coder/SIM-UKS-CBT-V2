<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiObat extends Model
{
    protected $table = 'transaksi_obat';

    protected $fillable = ['obat_id', 'jenis_transaksi', 'jumlah', 'tanggal', 'keterangan'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    protected static function booted(): void
    {
        static::creating(function (TransaksiObat $transaksi) {
            if ($transaksi->jenis_transaksi === 'keluar') {
                $obat = Obat::lockForUpdate()->findOrFail($transaksi->obat_id);

                if ($obat->stok < $transaksi->jumlah) {
                    throw new \DomainException('Stok obat tidak mencukupi.');
                }
            }
        });

        static::created(function (TransaksiObat $transaksi) {
            $query = Obat::whereKey($transaksi->obat_id);

            if ($transaksi->jenis_transaksi === 'masuk') {
                $query->increment('stok', $transaksi->jumlah);
            } else {
                $query->decrement('stok', $transaksi->jumlah);
            }
        });
    }

    public function obat(): BelongsTo
    {
        return $this->belongsTo(Obat::class);
    }
}
