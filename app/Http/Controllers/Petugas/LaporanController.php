<?php

namespace App\Http\Controllers\Petugas;

use App\Exports\CekKesehatanExport;
use App\Exports\KunjunganExport;
use App\Exports\ObatExport;
use App\Exports\TransaksiObatExport;
use App\Http\Controllers\Controller;
use App\Models\CekKesehatan;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\TransaksiObat;
use App\Queries\LaporanQuery;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return view('petugas.laporan.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'keluhan' => LaporanQuery::keluhanTerbanyak(),
            'obatTerbanyak' => LaporanQuery::obatTerbanyakDiberikan(),
            'siswaTersering' => LaporanQuery::siswaTersering(),
            'perStatus' => LaporanQuery::kunjunganPerStatus(),
            'grafik' => LaporanQuery::kunjunganPerHari(30),
            'rekapStok' => LaporanQuery::rekapStokObat($dari, $sampai),
        ]);
    }

    /* ============ EXCEL (Maatwebsite) ============ */

    public function kunjunganExcel(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return Excel::download(new KunjunganExport($dari, $sampai, $request->status), "laporan-kunjungan-{$dari}_{$sampai}.xlsx");
    }

    public function obatExcel()
    {
        return Excel::download(new ObatExport, 'laporan-stok-obat-'.now()->format('Y-m-d').'.xlsx');
    }

    public function transaksiExcel(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return Excel::download(new TransaksiObatExport($dari, $sampai), "laporan-transaksi-obat-{$dari}_{$sampai}.xlsx");
    }

    public function cekKesehatanExcel(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        return Excel::download(
            new CekKesehatanExport(dari: $dari, sampai: $sampai, status: $request->status, statusKesehatan: $request->status_kesehatan),
            "laporan-cek-kesehatan-{$dari}_{$sampai}.xlsx"
        );
    }

    /* ============ PDF (DomPDF) ============ */

    public function kunjunganPdf(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $data = Kunjungan::with(['user.siswa', 'obat'])
            ->whereDate('date', '>=', $dari)
            ->whereDate('date', '<=', $sampai)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('date')
            ->get();

        return Pdf::loadView('pdf.laporan-kunjungan', compact('data', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape')
            ->download("laporan-kunjungan-{$dari}_{$sampai}.pdf");
    }

    public function obatPdf()
    {
        $data = Obat::orderBy('nama_obat')->get();

        return Pdf::loadView('pdf.laporan-obat', compact('data'))
            ->setPaper('a4')
            ->download('laporan-stok-obat-'.now()->format('Y-m-d').'.pdf');
    }

    public function transaksiPdf(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $data = TransaksiObat::with('obat')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')->orderBy('id')
            ->get();
        $rekap = LaporanQuery::rekapStokObat($dari, $sampai);

        return Pdf::loadView('pdf.laporan-transaksi', compact('data', 'rekap', 'dari', 'sampai'))
            ->setPaper('a4')
            ->download("laporan-transaksi-obat-{$dari}_{$sampai}.pdf");
    }

    public function cekKesehatanPdf(Request $request)
    {
        [$dari, $sampai] = $this->periode($request);

        $data = CekKesehatan::with(['user.siswa', 'petugas'])
            ->whereDate('tanggal_periksa', '>=', $dari)
            ->whereDate('tanggal_periksa', '<=', $sampai)
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->status_kesehatan, fn ($q, $sk) => $q->where('status_kesehatan', $sk))
            ->orderBy('tanggal_periksa')
            ->get();

        return Pdf::loadView('pdf.laporan-cek-kesehatan', compact('data', 'dari', 'sampai'))
            ->setPaper('a4', 'landscape')
            ->download("laporan-cek-kesehatan-{$dari}_{$sampai}.pdf");
    }

    private function periode(Request $request): array
    {
        $validated = $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        $dari = $validated['dari'] ?? now()->startOfMonth()->toDateString();
        $sampai = $validated['sampai'] ?? now()->toDateString();

        return [$dari, $sampai];
    }
}
