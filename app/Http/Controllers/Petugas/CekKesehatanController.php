<?php

namespace App\Http\Controllers\Petugas;

use App\Exports\CekKesehatanExport;
use App\Http\Controllers\Controller;
use App\Models\CekKesehatan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class CekKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['tanggal_periksa', 'status', 'status_kesehatan', 'imt'], true)
            ? $request->sort
            : 'tanggal_periksa';
        $dir = $request->dir === 'asc' ? 'asc' : 'desc';

        $cekKesehatan = CekKesehatan::query()
            ->with(['user.siswa', 'petugas'])
            ->when($request->q, function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('keperluan', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('user.siswa', fn ($s) => $s->where('nis', 'like', "%{$search}%"));
                });
            })
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->status_kesehatan, fn ($q, $sk) => $q->where('status_kesehatan', $sk))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_periksa', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_periksa', '<=', $d))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        $rekapStatus = CekKesehatan::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('petugas.cek-kesehatan.index', compact('cekKesehatan', 'rekapStatus', 'sort', 'dir'));
    }

    public function create()
    {
        $siswa = User::with('siswa')
            ->where('role', User::ROLE_SISWA)
            ->orderBy('name')
            ->get();

        return view('petugas.cek-kesehatan.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_SISWA)],
            'tanggal_periksa' => 'nullable|date',
            'keperluan' => 'nullable|string|max:255',
            'tinggi_badan' => 'required|numeric|min:50|max:250',
            'berat_badan' => 'required|numeric|min:15|max:300',
            'lingkar_perut' => 'nullable|numeric|min:20|max:200',
            'lingkar_lengan' => 'nullable|numeric|min:10|max:100',
            'status_kesehatan' => ['required', Rule::in(CekKesehatan::STATUS_KESEHATAN)],
            'catatan_petugas' => 'nullable|string|max:2000',
        ]);

        $imtData = CekKesehatan::hitungImt((float) $data['tinggi_badan'], (float) $data['berat_badan']);

        $cek = CekKesehatan::create([
            'user_id' => $data['user_id'],
            'petugas_id' => auth()->id(),
            'tanggal_periksa' => $data['tanggal_periksa'] ?? now(),
            'keperluan' => $data['keperluan'] ?: 'Cek Kesehatan Berkala',
            'tinggi_badan' => $data['tinggi_badan'],
            'berat_badan' => $data['berat_badan'],
            'lingkar_perut' => $data['lingkar_perut'] ?? null,
            'lingkar_lengan' => $data['lingkar_lengan'] ?? null,
            'imt' => $imtData['imt'],
            'kategori_gizi' => $imtData['kategori_gizi'],
            'status_kesehatan' => $data['status_kesehatan'],
            'catatan_petugas' => $data['catatan_petugas'] ?? null,
            'status' => CekKesehatan::STATUS_SELESAI,
        ]);

        return redirect()->route('petugas.cek-kesehatan.show', $cek)
            ->with('success', 'Data cek kesehatan berhasil disimpan.');
    }

    public function show(CekKesehatan $cekKesehatan)
    {
        $cekKesehatan->load(['user.siswa', 'petugas']);

        $riwayat = CekKesehatan::with('petugas')
            ->where('user_id', $cekKesehatan->user_id)
            ->whereKeyNot($cekKesehatan->id)
            ->latest('tanggal_periksa')
            ->take(5)
            ->get();

        return view('petugas.cek-kesehatan.show', compact('cekKesehatan', 'riwayat'));
    }

    public function update(Request $request, CekKesehatan $cekKesehatan)
    {
        $data = $request->validate([
            'tanggal_periksa' => 'nullable|date',
            'keperluan' => 'nullable|string|max:255',
            'tinggi_badan' => 'required|numeric|min:50|max:250',
            'berat_badan' => 'required|numeric|min:15|max:300',
            'lingkar_perut' => 'nullable|numeric|min:20|max:200',
            'lingkar_lengan' => 'nullable|numeric|min:10|max:100',
            'status_kesehatan' => ['required', Rule::in(CekKesehatan::STATUS_KESEHATAN)],
            'catatan_petugas' => 'nullable|string|max:2000',
        ]);

        $imtData = CekKesehatan::hitungImt((float) $data['tinggi_badan'], (float) $data['berat_badan']);

        $cekKesehatan->update([
            'petugas_id' => $cekKesehatan->petugas_id ?? auth()->id(),
            'tanggal_periksa' => $data['tanggal_periksa'] ?? $cekKesehatan->tanggal_periksa ?? now(),
            'keperluan' => $data['keperluan'] ?? $cekKesehatan->keperluan,
            'tinggi_badan' => $data['tinggi_badan'],
            'berat_badan' => $data['berat_badan'],
            'lingkar_perut' => $data['lingkar_perut'] ?? null,
            'lingkar_lengan' => $data['lingkar_lengan'] ?? null,
            'imt' => $imtData['imt'],
            'kategori_gizi' => $imtData['kategori_gizi'],
            'status_kesehatan' => $data['status_kesehatan'],
            'catatan_petugas' => $data['catatan_petugas'] ?? null,
            'status' => CekKesehatan::STATUS_SELESAI,
        ]);

        return redirect()->route('petugas.cek-kesehatan.show', $cekKesehatan)
            ->with('success', 'Hasil cek kesehatan berhasil disimpan.');
    }

    public function destroy(CekKesehatan $cekKesehatan)
    {
        $cekKesehatan->delete();

        return redirect()->route('petugas.cek-kesehatan.index')
            ->with('success', 'Data cek kesehatan dihapus.');
    }

    public function cetakPdf(CekKesehatan $cekKesehatan)
    {
        abort_if(! $cekKesehatan->isSelesai(), 403, 'Surat hanya dapat dicetak setelah pemeriksaan selesai.');
        $cekKesehatan->load(['user.siswa', 'petugas']);

        return Pdf::loadView('pdf.surat-cek-kesehatan', compact('cekKesehatan'))
            ->setPaper('a5', 'portrait')
            ->download("surat-cek-kesehatan-{$cekKesehatan->id}.pdf");
    }

    public function cetakExcel(CekKesehatan $cekKesehatan)
    {
        abort_if(! $cekKesehatan->isSelesai(), 403, 'Data hanya dapat diexport setelah pemeriksaan selesai.');

        return Excel::download(
            new CekKesehatanExport(cekId: $cekKesehatan->id),
            "hasil-cek-kesehatan-{$cekKesehatan->id}.xlsx"
        );
    }
}
