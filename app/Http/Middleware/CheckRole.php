<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware multi-role.
 * Contoh pemakaian: ->middleware('role:admin,petugas')
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Role akun utama cocok langsung (misal: admin atau petugas)
        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        // Siswa yang resmi diterima sebagai anggota PMR berhak mengakses route petugas saat piket
       // Siswa yang resmi diterima sebagai anggota PMR hanya bisa mengakses route petugas pada hari piketnya
        if (in_array('petugas', $roles, true) && $user->isAnggotaPmr()) {
            if (! $user->isPiketHariIni()) {
                session(['role_mode' => 'siswa']);

                return redirect()
                    ->route('siswa.pmr.index')
                    ->with('error', 'Mode Petugas UKS hanya dapat diakses pada hari jadwal jaga PMR Anda.');
            }

            if (session('role_mode') !== 'petugas') {
                session(['role_mode' => 'petugas']);
            }

            return $next($request);
        }

        // Siswa anggota PMR yang sedang di mode petugas tetap dapat membuka route siswa
        if (in_array('siswa', $roles, true) && $user->isSiswa()) {
            return $next($request);
        }

        // Siswa yang belum menjadi anggota PMR tidak diperbolehkan mengakses fitur petugas
        if ($user->isSiswa() && in_array('petugas', $roles, true) && ! $user->isAnggotaPmr()) {
            abort(403, 'Akses ditolak. Anda harus terdaftar dan diterima sebagai anggota PMR terlebih dahulu untuk mengakses fitur Petugas UKS.');
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
