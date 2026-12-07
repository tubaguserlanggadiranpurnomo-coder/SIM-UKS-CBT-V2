<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware multi-role.
 * Contoh pemakaian:
 * - ->middleware('role:admin,petugas,pmr') : Admin, Petugas tetap, dan Siswa PMR (saat hari piket)
 * - ->middleware('role:admin,petugas')     : Khusus Admin dan Petugas UKS tetap (Pembina)
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        // Role akun utama cocok langsung (admin, petugas, atau siswa)
        if (in_array($user->role, $roles, true)) {
            return $next($request);
        }

        if ($user->isSiswa()) {
            $user->loadMissing('siswa.anggotaPmr.jadwalJaga');
        }

        // Siswa anggota PMR hanya bisa mengakses route operasional petugas ('pmr') pada hari piketnya
        if (in_array('pmr', $roles, true) && $user->isAnggotaPmr()) {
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

        // Siswa PMR yang mencoba membuka route khusus Pembina/Admin (misal manajemen PMR & jadwal jaga)
        if ($user->isAnggotaPmr() && in_array('petugas', $roles, true) && ! in_array('pmr', $roles, true)) {
            abort(403, 'Akses ditolak. Fitur ini hanya dapat diakses oleh Petugas UKS tetap (Pembina) atau Admin.');
        }

        // Siswa biasa yang mencoba membuka fitur petugas
        if ($user->isSiswa() && (in_array('petugas', $roles, true) || in_array('pmr', $roles, true))) {
            abort(403, 'Akses ditolak. Anda harus terdaftar dan diterima sebagai anggota PMR terlebih dahulu untuk mengakses fitur Petugas UKS.');
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}