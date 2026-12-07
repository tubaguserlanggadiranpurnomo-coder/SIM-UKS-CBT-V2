<?php

namespace App\Http\Controllers\Siswa;

use App\Exports\CekKesehatanExport;
use App\Http\Controllers\Controller;
use App\Models\CekKesehatan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class CekKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $cekKesehatan = CekKesehatan::with('petugas')
            ->where('user_id', Auth::id())
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->status_kesehatan, fn ($q, $sk) => $q->where('status_kesehatan', $sk))
            ->latest('tanggal_periksa')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.cek-kesehatan.index', compact('cekKesehatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keperluan' => 'nullable|string|max:255',
        ]);

        $aktif = CekKesehatan::where('user_id', Auth::id())
            ->where('status', CekKesehatan::STATUS_MENUNGGU)
            ->exists();

        if ($aktif) {
            return back()->with('error', 'Anda masih memiliki pengajuan cek kesehatan yang menunggu pemeriksaan petugas.');
        }

        CekKesehatan::create([
            'user_id' => Auth::id(),
            'keperluan' => $request->keperluan ?: 'Cek Kesehatan Berkala',
            'status' => CekKesehatan::STATUS_MENUNGGU,
            'tanggal_periksa' => now(),
        ]);

        return back()->with('success', 'Pengajuan cek kesehatan berhasil dikirim. Silakan menuju ruang UKS untuk diperiksa.');
    }

    public function show(CekKesehatan $cekKesehatan)
    {
        abort_unless($cekKesehatan->user_id === Auth::id(), 403);
        $cekKesehatan->load(['user.siswa', 'petugas']);

        return view('siswa.cek-kesehatan.show', compact('cekKesehatan'));
    }

    public function batal(CekKesehatan $cekKesehatan)
    {
        abort_unless($cekKesehatan->user_id === Auth::id(), 403);

        if ($cekKesehatan->status !== CekKesehatan::STATUS_MENUNGGU) {
            return back()->with('error', 'Pengajuan yang sudah diperiksa tidak dapat dibatalkan.');
        }

        $cekKesehatan->delete();

        return back()->with('success', 'Pengajuan cek kesehatan dibatalkan.');
    }

    public function cetakPdf(CekKesehatan $cekKesehatan)
    {
        abort_unless($cekKesehatan->user_id === Auth::id(), 403);
        abort_if(! $cekKesehatan->isSelesai(), 403, 'Surat hanya dapat dicetak setelah pemeriksaan selesai.');

        $cekKesehatan->load(['user.siswa', 'petugas']);

        return Pdf::loadView('pdf.surat-cek-kesehatan', compact('cekKesehatan'))
            ->setPaper('a5', 'portrait')
            ->download("surat-cek-kesehatan-{$cekKesehatan->id}.pdf");
    }

    public function cetakExcel(CekKesehatan $cekKesehatan)
    {
        abort_unless($cekKesehatan->user_id === Auth::id(), 403);
        abort_if(! $cekKesehatan->isSelesai(), 403, 'Data hanya dapat diexport setelah pemeriksaan selesai.');

        return Excel::download(
            new CekKesehatanExport(cekId: $cekKesehatan->id),
            "hasil-cek-kesehatan-{$cekKesehatan->id}.xlsx"
        );
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new CekKesehatanExport(userId: Auth::id(), status: $request->status),
            'riwayat-cek-kesehatan-saya-'.now()->format('Y-m-d').'.xlsx'
        );
    }
}
