<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Data Siswa: menyimpan ke tabel users + siswa (DB TRANSACTION).
 */
class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $sort = in_array($request->sort, ['name', 'nis', 'rombel', 'rayon', 'kunjungan_count'], true) ? $request->sort : 'name';
        $dir = $request->dir === 'desc' ? 'desc' : 'asc';

        $siswa = Siswa::query()
            ->select('siswa.*')
            ->join('users', 'users.id', '=', 'siswa.user_id')
            ->with(['user', 'anggotaPmr'])
            ->addSelect(['kunjungan_count' => Kunjungan::selectRaw('COUNT(*)')->whereColumn('kunjungan.user_id', 'siswa.user_id')])
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('users.name', 'like', "%{$s}%")->orWhere('siswa.nis', 'like', "%{$s}%")))
            ->when($request->rayon, fn ($q, $r) => $q->where('siswa.rayon', $r))
            ->when($request->rombel, fn ($q, $r) => $q->where('siswa.rombel', $r))
            ->when($request->jenis_kelamin, fn ($q, $j) => $q->where('siswa.jenis_kelamin', $j))
            ->orderBy($sort === 'name' ? 'users.name' : $sort, $dir)
            ->paginate(10)
            ->withQueryString();

        $rayonList = Siswa::distinct()->orderBy('rayon')->pluck('rayon');
        $rombelList = Siswa::distinct()->orderBy('rombel')->pluck('rombel');

        return view('petugas.siswa.index', compact('siswa', 'rayonList', 'rombelList', 'sort', 'dir'));
    }

    public function create()
    {
        return view('petugas.siswa.form', ['siswa' => new Siswa]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make(! empty($data['password']) ? $data['password'] : $data['nis']),
                'role' => User::ROLE_SISWA,
            ]);

            $user->siswa()->create(collect($data)->only(['nis', 'rayon', 'rombel', 'jenis_kelamin', 'golongan_darah'])->all());
        });

        return redirect()->route('petugas.siswa.index')->with('success', 'Data siswa ditambahkan. Password default = NIS (jika tidak diisi).');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load(['user.kunjungan' => fn ($q) => $q->with('obat')->latest('date'), 'anggotaPmr.jadwalJaga', 'pendaftaranPmr']);

        return view('petugas.siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $siswa->load('user');

        return view('petugas.siswa.form', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $data = $this->validated($request, $siswa);

        DB::transaction(function () use ($siswa, $data) {
            $userData = ['name' => $data['name'], 'email' => $data['email']];
            if (! empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }
            $siswa->user->update($userData);
            $siswa->update(collect($data)->only(['nis', 'rayon', 'rombel', 'jenis_kelamin', 'golongan_darah'])->all());
        });

        return redirect()->route('petugas.siswa.index')->with('success', 'Data siswa diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        // menghapus user → siswa ikut terhapus (cascade)
        DB::transaction(fn () => $siswa->user->delete());

        return redirect()->route('petugas.siswa.index')->with('success', 'Data siswa dihapus.');
    }

    private function validated(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($siswa?->user_id)],
            'password' => 'nullable|min:6',
            'nis' => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswa?->id)],
            'rayon' => 'required|string|max:50',
            'rombel' => 'required|string|max:50',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
        ]);
    }
}
