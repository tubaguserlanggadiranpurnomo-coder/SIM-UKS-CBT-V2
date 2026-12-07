<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Logika stok obat telah dipindahkan ke model event (TransaksiObat & DetailPemberianObat).
 * Migrasi ini dipertahankan hanya untuk memastikan trigger lama dihapus jika masih ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->down();
    }

    public function down(): void
    {
        foreach ([
            'trg_transaksi_obat_before_insert',
            'trg_transaksi_obat_after_insert',
            'trg_detail_pemberian_after_insert',
            'trg_detail_pemberian_after_delete',
        ] as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger}");
        }
    }
};
