<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Petugas\AgendaController;
use App\Http\Controllers\Petugas\CekKesehatanController as PetugasCekKesehatanController;
use App\Http\Controllers\Petugas\JadwalJagaController;
use App\Http\Controllers\Petugas\KunjunganController;
use App\Http\Controllers\Petugas\LaporanController;
use App\Http\Controllers\Petugas\ObatController;
use App\Http\Controllers\Petugas\P3kController;
use App\Http\Controllers\Petugas\PmrController;
use App\Http\Controllers\Petugas\SiswaController;
use App\Http\Controllers\Petugas\TransaksiObatController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Siswa;
use App\Models\AgendaKegiatan;
use App\Models\JadwalJaga;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $now = now('Asia/Jakarta');
    $mapHari = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
    $hariIni = $mapHari[$now->dayOfWeekIso] ?? '';

    $agenda = AgendaKegiatan::whereDate('tanggal', '>=', today())->orderBy('tanggal')->take(3)->get();
    $piketHariIniCount = Cache::remember("welcome_piket_{$now->toDateString()}", now()->addSeconds(60), fn () => JadwalJaga::where('hari', $hariIni)->count());
    $isUksBuka = in_array($hariIni, JadwalJaga::HARI, true)
        && $now->betweenIncluded($now->copy()->setTime(7, 0), $now->copy()->setTime(12, 30));

    return view('welcome', compact('agenda', 'piketHariIniCount', 'isUksBuka'));
})->name('home');

/* ================= AUTH ================= */
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->dashboardRoute()))->name('dashboard');
    Route::post('/switch-mode', [AuthController::class, 'switchRoleMode'])->name('switch-mode');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'password'])->name('profile.password');
});

/* ================= SISWA ================= */
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'indexSiswa'])->name('dashboard');

    Route::get('/kunjungan', [Siswa\KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan', [Siswa\KunjunganController::class, 'store'])->name('kunjungan.store');
    Route::get('/kunjungan/{kunjungan}', [Siswa\KunjunganController::class, 'show'])->name('kunjungan.show');
    Route::delete('/kunjungan/{kunjungan}', [Siswa\KunjunganController::class, 'batal'])->name('kunjungan.batal');

    Route::get('/cek-kesehatan', [Siswa\CekKesehatanController::class, 'index'])->name('cek-kesehatan.index');
    Route::post('/cek-kesehatan', [Siswa\CekKesehatanController::class, 'store'])->name('cek-kesehatan.store');
    Route::get('/cek-kesehatan/export/excel', [Siswa\CekKesehatanController::class, 'exportExcel'])->name('cek-kesehatan.export.excel');
    Route::get('/cek-kesehatan/{cekKesehatan}', [Siswa\CekKesehatanController::class, 'show'])->name('cek-kesehatan.show');
    Route::delete('/cek-kesehatan/{cekKesehatan}', [Siswa\CekKesehatanController::class, 'batal'])->name('cek-kesehatan.batal');
    Route::get('/cek-kesehatan/{cekKesehatan}/cetak-pdf', [Siswa\CekKesehatanController::class, 'cetakPdf'])->name('cek-kesehatan.cetak.pdf');
    Route::get('/cek-kesehatan/{cekKesehatan}/cetak-excel', [Siswa\CekKesehatanController::class, 'cetakExcel'])->name('cek-kesehatan.cetak.excel');

    Route::get('/pmr', [Siswa\PmrController::class, 'index'])->name('pmr.index');
    Route::post('/pmr/daftar', [Siswa\PmrController::class, 'daftar'])->name('pmr.daftar');

    Route::get('/agenda', [Siswa\AgendaController::class, 'index'])->name('agenda.index');
    Route::post('/agenda/{agenda}/ikut', [Siswa\AgendaController::class, 'ikut'])->name('agenda.ikut');
    Route::delete('/agenda/{agenda}/batal', [Siswa\AgendaController::class, 'batal'])->name('agenda.batal');
});

/* ================= PETUGAS UKS, ADMIN & PMR PIKET ================= */
Route::middleware(['auth', 'role:admin,petugas,pmr'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'indexPetugas'])->name('dashboard');

    // Kunjungan & rekam medis
    Route::get('/kunjungan/{kunjungan}/cetak', [KunjunganController::class, 'cetak'])->name('kunjungan.cetak');
    Route::patch('/kunjungan/{kunjungan}/status', [KunjunganController::class, 'updateStatus'])->name('kunjungan.status');
    Route::delete('/kunjungan/{kunjungan}/obat/{detail}', [KunjunganController::class, 'hapusObat'])->name('kunjungan.obat.hapus');
    Route::resource('kunjungan', KunjunganController::class)->except('edit');

    // Cek Kesehatan
    Route::get('/cek-kesehatan/{cekKesehatan}/cetak-pdf', [PetugasCekKesehatanController::class, 'cetakPdf'])->name('cek-kesehatan.cetak.pdf');
    Route::get('/cek-kesehatan/{cekKesehatan}/cetak-excel', [PetugasCekKesehatanController::class, 'cetakExcel'])->name('cek-kesehatan.cetak.excel');
    Route::resource('cek-kesehatan', PetugasCekKesehatanController::class)
        ->parameters(['cek-kesehatan' => 'cekKesehatan'])
        ->except('edit');

    // Data master
    Route::resource('obat', ObatController::class)->except('show');
    Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa']);

    // Transaksi stok obat
    Route::get('/transaksi-obat', [TransaksiObatController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi-obat', [TransaksiObatController::class, 'store'])->name('transaksi.store');

    // Manajemen PMR, Jadwal Jaga & Kotak P3K (KHUSUS Admin & Petugas UKS tetap / Pembina)
    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('p3k', P3kController::class)->except('show')->parameters(['p3k' => 'p3k']);
        Route::get('/pmr/pendaftaran', [PmrController::class, 'pendaftaran'])->name('pmr.pendaftaran');
        Route::post('/pmr/pendaftaran/{pendaftaran}/terima', [PmrController::class, 'terima'])->name('pmr.terima');
        Route::post('/pmr/pendaftaran/{pendaftaran}/tolak', [PmrController::class, 'tolak'])->name('pmr.tolak');
        Route::get('/pmr/anggota', [PmrController::class, 'anggota'])->name('pmr.anggota');
        Route::put('/pmr/anggota/{anggota}', [PmrController::class, 'updateAnggota'])->name('pmr.anggota.update');
        Route::delete('/pmr/anggota/{anggota}', [PmrController::class, 'destroyAnggota'])->name('pmr.anggota.destroy');

        Route::resource('jadwal', JadwalJagaController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    // Agenda kegiatan
    Route::resource('agenda', AgendaController::class)->parameters(['agenda' => 'agenda']);
    Route::post('/agenda/{agenda}/peserta', [AgendaController::class, 'tambahPeserta'])->name('agenda.peserta.tambah');
    Route::put('/agenda/{agenda}/kehadiran', [AgendaController::class, 'kehadiran'])->name('agenda.kehadiran');
    Route::delete('/agenda/{agenda}/peserta/{peserta}', [AgendaController::class, 'hapusPeserta'])->name('agenda.peserta.hapus');

    // Laporan & export
    Route::prefix('laporan')->name('laporan.')->controller(LaporanController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/kunjungan/excel', 'kunjunganExcel')->name('kunjungan.excel');
        Route::get('/kunjungan/pdf', 'kunjunganPdf')->name('kunjungan.pdf');
        Route::get('/obat/excel', 'obatExcel')->name('obat.excel');
        Route::get('/obat/pdf', 'obatPdf')->name('obat.pdf');
        Route::get('/transaksi/excel', 'transaksiExcel')->name('transaksi.excel');
        Route::get('/transaksi/pdf', 'transaksiPdf')->name('transaksi.pdf');
        Route::get('/cek-kesehatan/excel', 'cekKesehatanExcel')->name('cek-kesehatan.excel');
        Route::get('/cek-kesehatan/pdf', 'cekKesehatanPdf')->name('cek-kesehatan.pdf');
    });
});

/* ================= ADMIN ONLY ================= */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except('show');
});
