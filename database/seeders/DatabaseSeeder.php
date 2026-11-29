<?php

namespace Database\Seeders;

use App\Models\AnggotaPmr;
use App\Models\DataP3k;
use App\Models\DetailPemberianObat;
use App\Models\JadwalJaga;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\PendaftaranPmr;
use App\Models\Siswa;
use App\Models\TransaksiObat;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Model::unguarded(function () {
            $password = Hash::make('password123');

            // 1. Akun Multi-Role (Admin & Petugas UKS)
            User::create([
                'name' => 'Administrator UKS',
                'email' => 'admin@uks.sch.id',
                'password' => $password,
                'role' => 'admin',
                'no_hp' => '081200000001',
                'email_verified_at' => now(),
            ]);

            $petugas1 = User::create([
                'name' => 'Ns. Siti Rahmawati',
                'email' => 'petugas@uks.sch.id',
                'password' => $password,
                'role' => 'petugas',
                'no_hp' => '081200000002',
                'email_verified_at' => now(),
            ]);

            $petugas2 = User::create([
                'name' => 'Budi Santoso, S.Kep',
                'email' => 'petugas2@uks.sch.id',
                'password' => $password,
                'role' => 'petugas',
                'no_hp' => '081200000003',
                'email_verified_at' => now(),
            ]);

            // 2. Akun Siswa + Profil Siswa (Relasi 1:1)
            $dataSiswa = [
                ['name' => 'Raka Pratama',    'email' => 'raka@siswa.sch.id',   'nis' => '12309001', 'rayon' => 'Cicurug 1', 'rombel' => 'PPLG XI-1', 'jk' => 'Laki-laki', 'goldar' => 'O'],
                ['name' => 'Nadia Azzahra',   'email' => 'nadia@siswa.sch.id',  'nis' => '12309002', 'rayon' => 'Cisarua 2', 'rombel' => 'PPLG XI-2', 'jk' => 'Perempuan', 'goldar' => 'A'],
                ['name' => 'Fajar Nugroho',   'email' => 'fajar@siswa.sch.id',  'nis' => '12309003', 'rayon' => 'Tajur 3',   'rombel' => 'TJKT XI-1', 'jk' => 'Laki-laki', 'goldar' => 'B'],
                ['name' => 'Salsabila Putri', 'email' => 'salsa@siswa.sch.id',  'nis' => '12309004', 'rayon' => 'Sukasari 1','rombel' => 'DKV XI-1',  'jk' => 'Perempuan', 'goldar' => 'AB'],
                ['name' => 'Dimas Saputra',   'email' => 'dimas@siswa.sch.id',  'nis' => '12309005', 'rayon' => 'Wikrama 2', 'rombel' => 'PPLG X-1',  'jk' => 'Laki-laki', 'goldar' => 'O'],
            ];

            $siswaUsers = [];
            $siswaModels = [];

            foreach ($dataSiswa as $idx => $item) {
                $u = User::create([
                    'name' => $item['name'],
                    'email' => $item['email'],
                    'password' => $password,
                    'role' => 'siswa',
                    'no_hp' => '08130000001' . $idx,
                    'email_verified_at' => now(),
                ]);

                $s = Siswa::create([
                    'user_id' => $u->id,
                    'nis' => $item['nis'],
                    'rayon' => $item['rayon'],
                    'rombel' => $item['rombel'],
                    'jenis_kelamin' => $item['jk'],
                    'golongan_darah' => $item['goldar'],
                ]);

                $siswaUsers[] = $u;
                $siswaModels[] = $s;
            }

            // 3. Data Master Obat (stok awal cukup agar aman saat trigger berjalan)
            $paracetamol = Obat::create([
                'nama_obat' => 'Paracetamol 500mg',
                'stok' => 50,
                'satuan' => 'Tablet',
                'kadaluarsa' => now()->addMonths(10)->toDateString(),
            ]);

            $promag = Obat::create([
                'nama_obat' => 'Promag',
                'stok' => 30,
                'satuan' => 'Tablet',
                'kadaluarsa' => now()->addMonths(8)->toDateString(),
            ]);

            $betadine = Obat::create([
                'nama_obat' => 'Betadine Antiseptik 30ml',
                'stok' => 8, // Sengaja <=10 agar memicu alert stok menipis
                'satuan' => 'Botol',
                'kadaluarsa' => now()->addMonths(12)->toDateString(),
            ]);

            $minyakKayuPutih = Obat::create([
                'nama_obat' => 'Minyak Kayu Putih 60ml',
                'stok' => 15,
                'satuan' => 'Botol',
                'kadaluarsa' => now()->addDays(15)->toDateString(), // Sengaja <=30 hari agar memicu alert kadaluarsa
            ]);

            // 4. Transaksi Stok Masuk Manual (trigger akan otomatis menambah stok di tabel obat)
            TransaksiObat::create([
                'obat_id' => $paracetamol->id,
                'jenis_transaksi' => 'masuk',
                'jumlah' => 20,
                'tanggal' => now()->subDays(5)->toDateString(),
                'keterangan' => 'Restok rutin bulanan UKS',
            ]);

            // 5. Data Kunjungan UKS
            $kunjungan1 = Kunjungan::create([
                'user_id' => $siswaUsers[0]->id,
                'petugas_id' => $petugas1->id,
                'keluhan' => 'Pusing dan demam ringan sejak jam pelajaran kedua',
                'diagnosa' => 'Febris ringan / kelelahan',
                'tindakan' => 'Istirahat 30 menit di ruang UKS dan pemberian paracetamol',
                'status' => 'Selesai',
                'date' => now()->subDays(2),
            ]);

            $kunjungan2 = Kunjungan::create([
                'user_id' => $siswaUsers[1]->id,
                'petugas_id' => $petugas2->id,
                'keluhan' => 'Nyeri ulu hati karena belum sarapan',
                'diagnosa' => 'Gastritis ringan (maag)',
                'tindakan' => 'Pemberian obat maag dan anjuran makan teratur',
                'status' => 'Diperiksa',
                'date' => now()->subDay(),
            ]);

            Kunjungan::create([
                'user_id' => $siswaUsers[2]->id,
                'petugas_id' => null,
                'keluhan' => 'Luka lecet di lutut setelah olahraga',
                'diagnosa' => null,
                'tindakan' => null,
                'status' => 'Menunggu Validasi',
                'date' => now(),
            ]);

            // 6. Detail Pemberian Obat (otomatis memicu trigger transaksi keluar & pengurangan stok)
            DetailPemberianObat::create([
                'kunjungan_id' => $kunjungan1->id,
                'obat_id' => $paracetamol->id,
                'jumlah' => 2,
            ]);

            DetailPemberianObat::create([
                'kunjungan_id' => $kunjungan2->id,
                'obat_id' => $promag->id,
                'jumlah' => 1,
            ]);

            // 7. Data P3K (Inventaris Petugas)
            DataP3k::create([
                'nama_item' => 'Kasa Steril 16x16 cm',
                'kategori' => 'Perban & Luka',
                'jumlah' => 25,
                'satuan' => 'box',
                'kadaluarsa' => now()->addYear()->toDateString(),
                'lokasi_simpan' => 'Lemari P3K Utama - Rak 1',
                'alur_rujukan' => 'Jika luka dalam/perdarahan tidak berhenti dalam 10 menit, rujuk ke Puskesmas terdekat dengan persetujuan wali kelas.',
                'catatan' => 'Cek ketersediaan tiap awal bulan.',
            ]);

            DataP3k::create([
                'nama_item' => 'Termometer Digital',
                'kategori' => 'Alat Kesehatan',
                'jumlah' => 4,
                'satuan' => 'pcs',
                'kadaluarsa' => null,
                'lokasi_simpan' => 'Meja Pemeriksaan UKS',
                'alur_rujukan' => 'Jika suhu > 38.5°C disertai menggigil, hubungi orang tua dan rujuk ke fasilitas kesehatan.',
                'catatan' => 'Bersihkan ujung sensor dengan alkohol swab setiap selesai pakai.',
            ]);

            // 8. Data PMR (Pendaftaran, Anggota, dan Jadwal Jaga)
            PendaftaranPmr::create([
                'siswa_id' => $siswaModels[0]->id,
                'alasan' => 'Ingin belajar pertolongan pertama dan membantu kegiatan UKS.',
                'status' => 'Diterima',
            ]);

            PendaftaranPmr::create([
                'siswa_id' => $siswaModels[3]->id,
                'alasan' => 'Tertarik di bidang kesehatan sekolah dan kepalangmerahan.',
                'status' => 'Menunggu',
            ]);

            $anggota1 = AnggotaPmr::create([
                'siswa_id' => $siswaModels[0]->id,
                'jabatan' => 'Ketua PMR',
                'angkatan' => '2025/2026',
            ]);

            $anggota2 = AnggotaPmr::create([
                'siswa_id' => $siswaModels[1]->id,
                'jabatan' => 'Sekretaris',
                'angkatan' => '2025/2026',
            ]);

            JadwalJaga::create([
                'anggota_pmr_id' => $anggota1->id,
                'hari' => 'Senin',
                'jam_jaga' => '07:00 - 12:00',
            ]);

            JadwalJaga::create([
                'anggota_pmr_id' => $anggota2->id,
                'hari' => 'Selasa',
                'jam_jaga' => '07:00 - 12:00',
            ]);
        });
    }
}