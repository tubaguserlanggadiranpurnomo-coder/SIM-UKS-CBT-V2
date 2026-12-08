<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();

            return redirect()->intended(route($user->dashboardRoute()))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Registrasi multi-role:
     * - siswa   : tersimpan ke 2 tabel (users & siswa) via DB Transaction.
     * - petugas : tersimpan ke tabel users saja (role petugas), akses dashboard khusus petugas.
     *             Dilindungi kode pendaftaran (config 'uks.kode_pendaftaran').
     */
    public function register(Request $request)
    {
        $role = $request->input('role', User::ROLE_SISWA);

        if ($role === User::ROLE_PETUGAS) {
            return $this->registerPetugas($request);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'rayon' => 'required|string|max:50',
            'rombel' => 'required|string|max:50',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => User::ROLE_SISWA,
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nis' => $data['nis'],
                'rayon' => $data['rayon'],
                'rombel' => $data['rombel'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'golongan_darah' => $data['golongan_darah'] ?? null,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('siswa.dashboard')->with('success', 'Registrasi berhasil! Selamat datang di SIM-UKS.');
    }

    /**
     * Registrasi mandiri Petugas UKS dengan kode pendaftaran.
     * Role admin tetap hanya bisa dibuat melalui panel admin (admin/users).
     */
    private function registerPetugas(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'no_hp' => ['nullable', 'regex:/^08[0-9]{8,12}$/'],
            'kode_pendaftaran' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (! hash_equals((string) config('uks.kode_pendaftaran'), (string) $value)) {
                        $fail('Kode pendaftaran petugas tidak valid. Hubungi admin UKS untuk mendapatkan kode.');
                    }
                },
            ],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_PETUGAS,
            'no_hp' => $data['no_hp'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('petugas.dashboard')
            ->with('success', 'Registrasi petugas berhasil! Anda kini dapat mengakses seluruh fitur khusus Petugas UKS.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    /**
     * Beralih mode tampilan antara Siswa dan Petugas UKS bagi anggota PMR.
     */
    public function switchRoleMode(Request $request)
    {
        $user = $request->user();

        if (! $user->isAnggotaPmr()) {
            abort(403, 'Fitur ini khusus untuk anggota PMR.');
        }

        $mode = $request->input('mode') === 'petugas' ? 'petugas' : 'siswa';

        if ($mode === 'petugas' && ! $user->isPiketHariIni()) {
            session(['role_mode' => 'siswa']);

            return back()->with('error', 'Mode Petugas UKS hanya dapat diaktifkan pada hari dan jam jadwal piket Anda.');
        }

        session(['role_mode' => $mode]);

        return redirect()
            ->route($mode === 'petugas' ? 'petugas.dashboard' : 'siswa.dashboard')
            ->with('success', $mode === 'petugas' ? 'Berhasil beralih ke Mode Petugas UKS.' : 'Kembali ke Mode Siswa.');
    }
}
