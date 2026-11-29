<?php

namespace App\Queries;

use Illuminate\Support\Facades\DB;

/**
 * ORM TO QUERY SQL
 *
 * Kumpulan query mentah (raw SQL) yang sebelumnya ditulis menggunakan Eloquent ORM.
 * Setiap method menyertakan versi ORM-nya sebagai pembanding.
 */
class LaporanQuery
{
    /**
     * Statistik ringkas dashboard.
     *
     * ORM:
     *   User::where('role','siswa')->count();
     *   Obat::count();
     *   Kunjungan::where('status','Menunggu Validasi')->count();
     *   Kunjungan::whereDate('date', today())->count();
     */
    public static function statistik(): object
    {
        return DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM users WHERE role = 'siswa')                       AS total_siswa,
                (SELECT COUNT(*) FROM obat)                                             AS total_obat,
                (SELECT COUNT(*) FROM kunjungan WHERE status = 'Menunggu Validasi')     AS kunjungan_menunggu,
                (SELECT COUNT(*) FROM kunjungan WHERE DATE(`date`) = ?)                 AS kunjungan_hari_ini,
                (SELECT COUNT(*) FROM kunjungan)                                        AS total_kunjungan,
                (SELECT COUNT(*) FROM anggota_pmr)                                      AS total_pmr,
                (SELECT COUNT(*) FROM pendaftaran_pmr WHERE status = 'Menunggu')        AS pendaftar_pmr
        ", [today()->toDateString()]);
    }

    /**
     * Jumlah kunjungan per hari dalam N hari terakhir (untuk grafik).
     *
     * ORM:
     *   Kunjungan::selectRaw('DATE(date) as tgl, COUNT(*) as total')
     *       ->where('date', '>=', now()->subDays($hari))
     *       ->groupByRaw('DATE(date)')->orderBy('tgl')->get();
     */
    public static function kunjunganPerHari(int $hari = 7): array
    {
        $rows = DB::select('
            SELECT DATE(`date`) AS tgl, COUNT(*) AS total
            FROM kunjungan
            WHERE `date` >= ?
            GROUP BY DATE(`date`)
            ORDER BY tgl ASC
        ', [now()->subDays($hari - 1)->startOfDay()]);

        $map = collect($rows)->pluck('total', 'tgl');
        $labels = [];
        $data = [];
        for ($i = $hari - 1; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $labels[] = $d->translatedFormat('D, d M');
            $data[] = (int) ($map[$d->toDateString()] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Rekap jumlah kunjungan berdasarkan status.
     *
     * ORM:
     *   Kunjungan::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->get();
     */
    public static function kunjunganPerStatus(): array
    {
        return DB::select('SELECT status, COUNT(*) AS total FROM kunjungan GROUP BY status ORDER BY total DESC');
    }

    /**
     * 5 keluhan yang paling sering dikeluhkan.
     *
     * ORM:
     *   Kunjungan::select('keluhan', DB::raw('COUNT(*) as total'))
     *       ->groupBy('keluhan')->orderByDesc('total')->limit(5)->get();
     */
    public static function keluhanTerbanyak(int $limit = 5): array
    {
        return DB::select('
            SELECT keluhan, COUNT(*) AS total
            FROM kunjungan
            GROUP BY keluhan
            ORDER BY total DESC
            LIMIT ?
        ', [$limit]);
    }

    /**
     * Obat yang paling banyak diberikan (JOIN detail_pemberian_obat & obat).
     *
     * ORM:
     *   DetailPemberianObat::with('obat')
     *       ->select('obat_id', DB::raw('SUM(jumlah) as total'))
     *       ->groupBy('obat_id')->orderByDesc('total')->limit(5)->get();
     */
    public static function obatTerbanyakDiberikan(int $limit = 5): array
    {
        return DB::select('
            SELECT o.nama_obat, o.satuan, SUM(d.jumlah) AS total
            FROM detail_pemberian_obat d
            INNER JOIN obat o ON o.id = d.obat_id
            GROUP BY o.id, o.nama_obat, o.satuan
            ORDER BY total DESC
            LIMIT ?
        ', [$limit]);
    }

    /**
     * Siswa yang paling sering berkunjung ke UKS (JOIN users & siswa).
     *
     * ORM:
     *   User::where('role','siswa')->with('siswa')->withCount('kunjungan')
     *       ->orderByDesc('kunjungan_count')->limit(5)->get();
     */
    public static function siswaTersering(int $limit = 5): array
    {
        return DB::select("
            SELECT u.name, s.nis, s.rombel, s.rayon, COUNT(k.id) AS total
            FROM users u
            INNER JOIN siswa s ON s.user_id = u.id
            INNER JOIN kunjungan k ON k.user_id = u.id
            WHERE u.role = 'siswa'
            GROUP BY u.id, u.name, s.nis, s.rombel, s.rayon
            ORDER BY total DESC
            LIMIT ?
        ", [$limit]);
    }

    /**
     * Rekap transaksi obat (masuk & keluar) per obat dalam rentang tanggal.
     *
     * ORM:
     *   Obat::withSum(['transaksi as masuk' => fn($q) => $q->where('jenis_transaksi','masuk')], 'jumlah')
     *       ->withSum(['transaksi as keluar' => fn($q) => $q->where('jenis_transaksi','keluar')], 'jumlah')
     *       ->get();
     */
    public static function rekapStokObat(string $dari, string $sampai): array
{
    return DB::select("
        SELECT
            o.id,
            o.nama_obat,
            o.satuan,
            o.stok,
            o.kadaluarsa,
            COALESCE(SUM(CASE WHEN t.jenis_transaksi = 'masuk' THEN t.jumlah END), 0) AS total_masuk,
            COALESCE(SUM(CASE WHEN t.jenis_transaksi = 'keluar' THEN t.jumlah END), 0) AS total_keluar
        FROM obat o
        LEFT JOIN transaksi_obat t
            ON t.obat_id = o.id
            AND t.tanggal BETWEEN ? AND ?
        GROUP BY o.id, o.nama_obat, o.satuan, o.stok, o.kadaluarsa
        ORDER BY o.nama_obat ASC
    ", [$dari, $sampai]);
}

    /**
     * Rekap jadwal jaga PMR per hari (JOIN 4 tabel).
     *
     * ORM:
     *   JadwalJaga::with('anggotaPmr.siswa.user')->orderBy('hari')->get();
     */
    public static function jadwalJagaLengkap(): array
    {
        return DB::select("
            SELECT j.id, j.hari, j.jam_jaga, u.name, s.rombel, a.jabatan
            FROM jadwal_jaga j
            INNER JOIN anggota_pmr a ON a.id = j.anggota_pmr_id
            INNER JOIN siswa s ON s.id = a.siswa_id
            INNER JOIN users u ON u.id = s.user_id
            ORDER BY CASE j.hari
                WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3
                WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 ELSE 6 END, j.jam_jaga
        ");
    }
}
