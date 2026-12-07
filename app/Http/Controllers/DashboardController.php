<?php

namespace App\Http\Controllers;

use App\Models\AgendaKegiatan;
use App\Models\CekKesehatan;
use App\Models\JadwalJaga;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Queries\LaporanQuery;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function indexPetugas()
    {
        // Raw SQL (lihat App\Queries\LaporanQuery)
        $stat = LaporanQuery::statistik();
        $grafik = LaporanQuery::kunjunganPerHari(7);

        // ORM + eager loading: seluruh kunjungan aktif (Menunggu Validasi, Diperiksa, Istirahat)
        $antrian = Kunjungan::with('user.siswa')
            ->whereIn('status', ['Menunggu Validasi', 'Diperiksa', 'Istirahat'])
            ->oldest('date')
            ->take(6)
            ->get();

        $cekKesehatanMenunggu = CekKesehatan::with('user.siswa')
            ->where('status', CekKesehatan::STATUS_MENUNGGU)
            ->oldest('tanggal_periksa')
            ->take(5)
            ->get();
        $cekKesehatanMenungguCount = CekKesehatan::where('status', CekKesehatan::STATUS_MENUNGGU)->count();

        $obatMenipis = Obat::menipis()->orderBy('stok')->take(5)->get();
        $obatKadaluarsa = Obat::hampirKadaluarsa(30)->orderBy('kadaluarsa')->take(5)->get();

        $agendaMendatang = AgendaKegiatan::withCount('peserta')
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        $jagaHariIni = JadwalJaga::with('anggotaPmr.siswa.user')
            ->where('hari', now()->locale('id')->dayName)
            ->orderBy('jam_jaga')
            ->get();

        $totalSiswa = $stat->total_siswa ?? 0;
        $totalObat = $stat->total_obat ?? 0;
        $pendingCount = $stat->kunjungan_menunggu ?? 0;
        $totalKunjungan = $stat->total_kunjungan ?? 0;

        return view('petugas.dashboard', compact(
            'stat', 'grafik', 'antrian', 'cekKesehatanMenunggu', 'cekKesehatanMenungguCount',
            'obatMenipis', 'obatKadaluarsa', 'agendaMendatang', 'jagaHariIni',
            'totalSiswa', 'totalObat', 'pendingCount', 'totalKunjungan'
        ));
    }

    public function indexSiswa()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user()->load('siswa.anggotaPmr.jadwalJaga');

        $kunjungan = $user->kunjungan()->with('obat')->latest('date')->take(5)->get();
        $kunjunganAktif = $user->kunjungan()->whereIn('status', ['Menunggu Validasi', 'Diperiksa', 'Istirahat'])->latest('date')->first();
        $totalKunjungan = $user->kunjungan()->count();
        $cekKesehatanTerakhir = $user->cekKesehatan()->latest('tanggal_periksa')->first();

        $agenda = AgendaKegiatan::withCount('peserta')
            ->whereDate('tanggal', '>=', today())
            ->orderBy('tanggal')
            ->take(4)
            ->get();
        $agendaSaya = $user->agenda()->pluck('agenda_kegiatan.id')->all();

        $pendaftaranPmr = $user->siswa?->pendaftaranPmr()->latest()->first();

        return view('siswa.dashboard', compact(
            'user', 'kunjungan', 'kunjunganAktif', 'totalKunjungan', 'cekKesehatanTerakhir',
            'agenda', 'agendaSaya', 'pendaftaranPmr'
        ));
    }
}
