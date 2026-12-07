<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\DetailPemberianObat;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    /**
     * Daftar kunjungan dengan filter, pencarian, pengurutan & eager loading.
     */
    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['date', 'status', 'keluhan'], true) ? $request->sort : 'date';
        $dir = $request->dir === 'asc' ? 'asc' : 'desc';

        $kunjungan = Kunjungan::query()
            ->with(['user.siswa', 'obat'])                       // eager loading → cegah N+1
            ->when($request->q, function ($q, $search) {
                $q->where(function ($w) use ($search) {
                    $w->where('keluhan', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('user.siswa', fn ($s) => $s->where('nis', 'like', "%{$search}%"));
                });
            })
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('date', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('date', '<=', $d))
            ->orderBy($sort, $dir)
            ->paginate(10)
            ->withQueryString();

        $rekapStatus = Kunjungan::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')->pluck('total', 'status');

        return view('petugas.kunjungan.index', compact('kunjungan', 'rekapStatus', 'sort', 'dir'));
    }

    public function create()
    {
        $siswa = User::with('siswa')->where('role', User::ROLE_SISWA)->orderBy('name')->get();

        return view('petugas.kunjungan.create', compact('siswa'));
    }

    /**
     * Petugas mencatat kunjungan langsung (siswa datang ke UKS tanpa pengajuan online).
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', User::ROLE_SISWA)],
            'keluhan' => 'required|string|max:255',
            'date' => 'nullable|date',
        ]);

        $kunjungan = Kunjungan::create([
            'user_id' => $data['user_id'],
            'petugas_id' => auth()->id(), // fitur khusus petugas: pencatatan pemeriksa
            'keluhan' => $data['keluhan'],
            'date' => $data['date'] ?? now(),
            'status' => 'Diperiksa',
        ]);

        return redirect()->route('petugas.kunjungan.show', $kunjungan)
            ->with('success', 'Kunjungan dicatat. Silakan lengkapi hasil pemeriksaan.');
    }

    /**
     * Halaman pemeriksaan / rekam medis.
     */
    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['user.siswa', 'detailObat.obat']);

        $obat = Obat::where('stok', '>', 0)->orderBy('nama_obat')->get();

        $riwayat = Kunjungan::with('obat')
            ->where('user_id', $kunjungan->user_id)
            ->whereKeyNot($kunjungan->id)
            ->latest('date')
            ->take(5)
            ->get();

        return view('petugas.kunjungan.show', compact('kunjungan', 'obat', 'riwayat'));
    }

    /**
     * Simpan hasil pemeriksaan + pemberian obat.
     *
     * DATABASE TRANSACTION: update tabel kunjungan & insert detail_pemberian_obat.
     * MODEL EVENT: insert detail_pemberian_obat → otomatis insert transaksi_obat (keluar)
     *              → otomatis mengurangi stok di tabel obat.
     * Jika salah satu gagal (mis. stok kurang), seluruh perubahan dibatalkan (rollback).
     */
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Kunjungan::STATUS)],
            'diagnosa' => 'nullable|string',
            'tindakan' => 'nullable|string',
            'obat' => 'nullable|array',
            'obat.*.obat_id' => 'nullable|exists:obat,id',
            'obat.*.jumlah' => 'nullable|integer|min:1',
        ]);

        $items = collect($data['obat'] ?? [])
            ->filter(fn ($i) => ! empty($i['obat_id']) && ! empty($i['jumlah']))
            ->groupBy('obat_id')
            ->map(fn ($g, $id) => ['obat_id' => (int) $id, 'jumlah' => $g->sum('jumlah')]);

        try {
            DB::transaction(function () use ($kunjungan, $data, $items) {
                $kunjungan->update([
                    'status' => $data['status'],
                    'diagnosa' => $data['diagnosa'] ?? null,
                    'tindakan' => $data['tindakan'] ?? null,
                    'petugas_id' => $kunjungan->petugas_id ?? auth()->id(),
                ]);

                foreach ($items as $item) {
                    $obat = Obat::lockForUpdate()->findOrFail($item['obat_id']);

                    if ($obat->stok < $item['jumlah']) {
                        throw ValidationException::withMessages([
                            'obat' => "Stok {$obat->nama_obat} tidak mencukupi (tersisa {$obat->stok} {$obat->satuan}).",
                        ]);
                    }

                    // Model event akan mencatat transaksi_obat & mengurangi stok.
                    $kunjungan->detailObat()->create($item);
                }
            });
        } catch (\DomainException|QueryException $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan: stok obat tidak mencukupi atau terjadi kesalahan database.');
        }

        return redirect()->route('petugas.kunjungan.show', $kunjungan)
            ->with('success', 'Rekam medis berhasil disimpan'.($items->isNotEmpty() ? ' & stok obat diperbarui otomatis.' : '.'));
    }

    /**
     * Validasi cepat dari daftar (ubah status saja).
     */
    public function updateStatus(Request $request, Kunjungan $kunjungan)
    {
        $request->validate(['status' => ['required', Rule::in(Kunjungan::STATUS)]]);
        $kunjungan->update([
            'status' => $request->status,
            'petugas_id' => $kunjungan->petugas_id ?? auth()->id(),
        ]);

        return back()->with('success', "Status kunjungan {$kunjungan->user->name} diubah menjadi {$request->status}.");
    }

    /**
     * Batalkan pemberian obat → model event mengembalikan stok.
     */
    public function hapusObat(Kunjungan $kunjungan, DetailPemberianObat $detail)
    {
        abort_unless($detail->kunjungan_id === $kunjungan->id, 404);

        DB::transaction(fn () => $detail->delete());

        return back()->with('success', 'Pemberian obat dibatalkan, stok dikembalikan.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            // hapus satu per satu agar model event retur stok berjalan
            $kunjungan->detailObat()->get()->each->delete();
            $kunjungan->delete();
        });

        return redirect()->route('petugas.kunjungan.index')->with('success', 'Data kunjungan dihapus.');
    }

    /**
     * Cetak surat keterangan UKS (PDF - DomPDF).
     */
    public function cetak(Kunjungan $kunjungan)
    {
        $kunjungan->load(['user.siswa', 'detailObat.obat']);

        $pdf = Pdf::loadView('pdf.surat-keterangan', [
            'kunjungan' => $kunjungan,
            'petugas' => auth()->user(),
        ])->setPaper('a5', 'portrait');

        return $pdf->stream('surat-uks-'.$kunjungan->id.'.pdf');
    }
}
