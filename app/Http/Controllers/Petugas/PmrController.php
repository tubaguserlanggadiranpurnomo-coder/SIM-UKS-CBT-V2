<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AnggotaPmr;
use App\Models\PendaftaranPmr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PmrController extends Controller
{
    /* ================= PENDAFTARAN ================= */

    public function pendaftaran(Request $request)
    {
        $status = $request->status ?? 'Menunggu';

        $pendaftaran = PendaftaranPmr::with('siswa.user')
            ->when($status !== 'Semua', fn ($q) => $q->where('status', $status))
            ->when($request->q, fn ($q, $s) => $q->whereHas('siswa.user', fn ($u) => $u->where('name', 'like', "%{$s}%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $rekap = PendaftaranPmr::select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status');

        return view('petugas.pmr.pendaftaran', compact('pendaftaran', 'rekap', 'status'));
    }

    /**
     * Terima pendaftaran: update pendaftaran_pmr + insert anggota_pmr (DB TRANSACTION).
     */
    public function terima(Request $request, PendaftaranPmr $pendaftaran)
    {
        $data = $request->validate([
            'jabatan' => ['required', Rule::in(AnggotaPmr::JABATAN)],
            'angkatan' => 'required|string|max:10',
        ]);

        if ($pendaftaran->status !== 'Menunggu') {
            return back()->with('error', 'Pendaftaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($pendaftaran, $data) {
            $pendaftaran->update(['status' => 'Diterima']);

            AnggotaPmr::updateOrCreate(
                ['siswa_id' => $pendaftaran->siswa_id],
                ['jabatan' => $data['jabatan'], 'angkatan' => $data['angkatan']]
            );
        });

        return back()->with('success', $pendaftaran->siswa->user->name.' resmi menjadi anggota PMR.');
    }

    public function tolak(PendaftaranPmr $pendaftaran)
    {
        if ($pendaftaran->status !== 'Menunggu') {
            return back()->with('error', 'Pendaftaran ini sudah diproses sebelumnya.');
        }

        $pendaftaran->update(['status' => 'Ditolak']);

        return back()->with('success', 'Pendaftaran ditolak.');
    }

    /* ================= ANGGOTA ================= */

    public function anggota(Request $request)
    {
        $anggota = AnggotaPmr::with('siswa.user')
            ->withCount('jadwalJaga')
            ->when($request->q, fn ($q, $s) => $q->whereHas('siswa.user', fn ($u) => $u->where('name', 'like', "%{$s}%")))
            ->when($request->angkatan, fn ($q, $a) => $q->where('angkatan', $a))
            ->when($request->jabatan, fn ($q, $j) => $q->where('jabatan', $j))
            ->orderByRaw("CASE jabatan WHEN 'Ketua' THEN 1 WHEN 'Wakil Ketua' THEN 2 WHEN 'Sekretaris' THEN 3 WHEN 'Bendahara' THEN 4 WHEN 'Koordinator' THEN 5 ELSE 6 END")
            ->paginate(12)
            ->withQueryString();

        $angkatanList = AnggotaPmr::distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('petugas.pmr.anggota', compact('anggota', 'angkatanList'));
    }

    public function updateAnggota(Request $request, AnggotaPmr $anggota)
    {
        $anggota->update($request->validate([
            'jabatan' => ['required', Rule::in(AnggotaPmr::JABATAN)],
            'angkatan' => 'required|string|max:10',
        ]));

        return back()->with('success', 'Data anggota diperbarui.');
    }

    public function destroyAnggota(AnggotaPmr $anggota)
    {
        $anggota->delete();

        return back()->with('success', 'Anggota dikeluarkan dari PMR.');
    }
}
