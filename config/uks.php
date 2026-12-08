<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi SIM-UKS
|--------------------------------------------------------------------------
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Kode Pendaftaran Petugas UKS
    |--------------------------------------------------------------------------
    | Dibutuhkan saat registrasi mandiri role "petugas" di halaman /register.
    | Bagikan kode ini hanya kepada guru/petugas UKS yang resmi.
    | Ubah melalui .env: UKS_KODE_PENDAFTARAN=kode-rahasia-anda
    */

    'kode_pendaftaran' => env('UKS_KODE_PENDAFTARAN', 'UKS-PETUGAS-2026'),

    /*
    |--------------------------------------------------------------------------
    | Daftar Pilihan Keluhan Cepat Siswa
    |--------------------------------------------------------------------------
    */
    'keluhan_cepat' => [
        'Pusing / Migrain',
        'Sakit Perut / Maag',
        'Demam / Panas',
        'Mual / Muntah',
        'Luka / Cedera',
        'Sesak Nafas / Asma',
    ],

    /*
    |--------------------------------------------------------------------------
    | Informasi Operasional UKS (Halaman Depan & Footer)
    |--------------------------------------------------------------------------
    */
    'info' => [
        'lokasi' => env('UKS_LOKASI', 'Ruang UKS SMK Wikrama Bogor'),
        'hari_layanan' => env('UKS_HARI_LAYANAN', 'Senin – Jumat'),
        'jam_layanan' => env('UKS_JAM_LAYANAN', '07.00 – 12.30 WIB'),
        'kontak' => env('UKS_KONTAK', 'Hubungi Pembina UKS / Ruang Piket'),
    ],

];
