<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AnggotaPmr;
use App\Models\JadwalJaga;
use App\Queries\LaporanQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalJagaController extends Controller
{
    public function index()
    {
        // Raw SQL join 4 tabel
        $jadwal = collect(LaporanQuery::jadwalJagaLengkap())->groupBy('hari');
        $anggota = AnggotaPmr::with('siswa.user')->get()->sortBy('siswa.user.name');

        return view('petugas.jadwal.index', compact('jadwal', 'anggota'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if (JadwalJaga::where($data)->exists()) {
            return back()->with('error', 'Anggota tersebut sudah dijadwalkan pada hari & jam yang sama.');
        }

        JadwalJaga::create($data);

        return back()->with('success', 'Jadwal jaga ditambahkan.');
    }

    public function update(Request $request, JadwalJaga $jadwal)
    {
        $data = $this->validated($request);

        if (JadwalJaga::where($data)->whereKeyNot($jadwal->id)->exists()) {
            return back()->with('error', 'Anggota tersebut sudah dijadwalkan pada hari & jam yang sama.');
        }

        $jadwal->update($data);

        return back()->with('success', 'Jadwal jaga diperbarui.');
    }

    public function destroy(JadwalJaga $jadwal)
    {
        $jadwal->delete();

        return back()->with('success', 'Jadwal jaga dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'anggota_pmr_id' => 'required|exists:anggota_pmr,id',
            'hari' => ['required', Rule::in(JadwalJaga::HARI)],
            'jam_jaga' => ['required', Rule::in(JadwalJaga::JAM)],
        ]);
    }
}
