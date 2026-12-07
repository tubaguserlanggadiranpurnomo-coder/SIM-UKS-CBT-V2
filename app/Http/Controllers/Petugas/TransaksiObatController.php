<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\TransaksiObat;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransaksiObatController extends Controller
{
    public function index(Request $request)
    {
        $transaksi = TransaksiObat::with('obat')
            ->when($request->jenis, fn ($q, $j) => $q->where('jenis_transaksi', $j))
            ->when($request->obat_id, fn ($q, $id) => $q->where('obat_id', $id))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d))
            ->latest('tanggal')->latest('id')
            ->paginate(15)
            ->withQueryString();

        $obat = Obat::orderBy('nama_obat')->get();

        $total = [
            'masuk' => (int) TransaksiObat::where('jenis_transaksi', 'masuk')->sum('jumlah'),
            'keluar' => (int) TransaksiObat::where('jenis_transaksi', 'keluar')->sum('jumlah'),
        ];

        return view('petugas.transaksi.index', compact('transaksi', 'obat', 'total'));
    }

    /**
     * Catat stok masuk / keluar manual.
     * Validasi & pembaruan stok di tabel obat ditangani oleh model event TransaksiObat.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'obat_id' => 'required|exists:obat,id',
            'jenis_transaksi' => ['required', Rule::in(['masuk', 'keluar'])],
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(fn () => TransaksiObat::create($data));
        } catch (\DomainException|QueryException) {
            return back()->withInput()->with('error', 'Transaksi ditolak: stok obat tidak mencukupi.');
        }

        return back()->with('success', 'Transaksi stok '.$data['jenis_transaksi'].' berhasil dicatat. Stok obat diperbarui otomatis.');
    }
}
