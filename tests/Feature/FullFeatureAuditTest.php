<?php

namespace Tests\Feature;

use App\Models\AgendaKegiatan;
use App\Models\AnggotaPmr;
use App\Models\CekKesehatan;
use App\Models\DataP3k;
use App\Models\JadwalJaga;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\PendaftaranPmr;
use App\Models\PesertaAgenda;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FullFeatureAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function createSiswaUser(array $userOverrides = [], array $siswaOverrides = []): User
    {
        $user = User::factory()->create(array_merge([
            'role' => User::ROLE_SISWA,
        ], $userOverrides));

        Siswa::create(array_merge([
            'user_id' => $user->id,
            'nis' => (string) fake()->unique()->numerify('########'),
            'rayon' => 'Cicurug 1',
            'rombel' => 'PPLG XI-1',
            'jenis_kelamin' => 'Laki-laki',
            'golongan_darah' => 'O',
        ], $siswaOverrides));

        return $user->load('siswa');
    }

    public function test_guest_home_login_logout_and_profile_features(): void
    {
        AgendaKegiatan::create([
            'nama_agenda' => 'Donor Darah Sekolah',
            'tanggal' => now()->addDays(3)->toDateString(),
            'lokasi' => 'Aula Utama',
            'keterangan' => 'Kegiatan rutin',
        ]);

        $this->get(route('home'))->assertOk()->assertSee('Donor Darah Sekolah');
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        $siswa = $this->createSiswaUser(['password' => Hash::make('password123')]);

        // Login gagal
        $this->post('/login', [
            'email' => $siswa->email,
            'password' => 'salah-banget',
        ])->assertSessionHasErrors('email');

        // Login berhasil
        $this->post('/login', [
            'email' => $siswa->email,
            'password' => 'password123',
        ])->assertRedirect(route('siswa.dashboard'));

        $this->actingAs($siswa)->get(route('dashboard'))->assertRedirect(route('siswa.dashboard'));

        // Profil edit, update, & ganti password
        $this->actingAs($siswa)->get(route('profile.edit'))->assertOk();
        $this->actingAs($siswa)->put(route('profile.update'), [
            'name' => 'Siswa Updated',
            'email' => $siswa->email,
            'rayon' => 'Tajur 2',
            'rombel' => 'TJKT XII-1',
            'jenis_kelamin' => 'Laki-laki',
            'golongan_darah' => 'A',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $siswa->id, 'name' => 'Siswa Updated']);
        $this->assertDatabaseHas('siswa', ['user_id' => $siswa->id, 'rayon' => 'Tajur 2', 'golongan_darah' => 'A']);

        // Password lama salah
        $this->actingAs($siswa)->put(route('profile.password'), [
            'password_lama' => 'wrongpass',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('password_lama');

        // Password lama benar
        $this->actingAs($siswa)->put(route('profile.password'), [
            'password_lama' => 'password123',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('newpass123', $siswa->fresh()->password));

        // Logout
        $this->actingAs($siswa)->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_admin_user_management_crud_and_guards(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $siswa = $this->createSiswaUser();

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.create'))->assertOk();

        // Create petugas
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Petugas Baru',
            'email' => 'petugasbaru@example.com',
            'role' => User::ROLE_PETUGAS,
            'password' => 'secret123',
        ])->assertRedirect(route('admin.users.index'));

        $petugas = User::where('email', 'petugasbaru@example.com')->firstOrFail();

        // Edit & update petugas
        $this->actingAs($admin)->get(route('admin.users.edit', $petugas))->assertOk();
        $this->actingAs($admin)->put(route('admin.users.update', $petugas), [
            'name' => 'Petugas Diubah',
            'email' => 'petugasbaru@example.com',
            'role' => User::ROLE_PETUGAS,
        ])->assertRedirect(route('admin.users.index'));
        $this->assertSame('Petugas Diubah', $petugas->fresh()->name);

        // Admin tidak bisa menurunkan role atau menghapus akun sendiri
        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => User::ROLE_PETUGAS,
        ])->assertSessionHas('error');
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertSessionHas('error');

        // Admin tidak bisa mengelola siswa lewat admin.users
        $this->actingAs($admin)->get(route('admin.users.edit', $siswa))->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $siswa))->assertNotFound();

        // Hapus petugas
        $this->actingAs($admin)->delete(route('admin.users.destroy', $petugas))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $petugas->id]);
    }

    public function test_siswa_kunjungan_cek_kesehatan_pmr_dan_agenda_flows(): void
    {
        $siswa = $this->createSiswaUser();
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);

        // Dashboard siswa
        $this->actingAs($siswa)->get(route('siswa.dashboard'))->assertOk();

        // Kunjungan siswa: tidak boleh duplikat Menunggu Validasi
        $this->actingAs($siswa)->get(route('siswa.kunjungan.index'))->assertOk();
        $this->actingAs($siswa)->post(route('siswa.kunjungan.store'), [
            'keluhan' => 'Sakit kepala',
            'keluhan_cepat' => ['Demam', 'Sakit kepala'],
        ])->assertRedirect();
        $this->actingAs($siswa)->post(route('siswa.kunjungan.store'), [
            'keluhan' => 'Mual lagi',
        ])->assertSessionHas('error');

        $kunjungan = Kunjungan::where('user_id', $siswa->id)->firstOrFail();
        $this->actingAs($siswa)->get(route('siswa.kunjungan.show', $kunjungan))->assertOk();

        // Cek kesehatan siswa: ajukan, lihat, batalkan, lalu buat & selesaikan oleh petugas -> cetak PDF & Excel
        $this->actingAs($siswa)->get(route('siswa.cek-kesehatan.index'))->assertOk();
        $this->actingAs($siswa)->post(route('siswa.cek-kesehatan.store'), [
            'keperluan' => 'Persyaratan Lomba',
        ])->assertRedirect();
        $this->actingAs($siswa)->post(route('siswa.cek-kesehatan.store'), [
            'keperluan' => 'Duplikat',
        ])->assertSessionHas('error');

        $cekPending = CekKesehatan::where('user_id', $siswa->id)->firstOrFail();
        $this->actingAs($siswa)->get(route('siswa.cek-kesehatan.show', $cekPending))->assertOk();
        $this->actingAs($siswa)->delete(route('siswa.cek-kesehatan.batal', $cekPending))->assertRedirect();
        $this->assertDatabaseMissing('cek_kesehatan', ['id' => $cekPending->id]);

        // Buat lagi dan selesaikan lewat petugas
        $this->actingAs($siswa)->post(route('siswa.cek-kesehatan.store'), ['keperluan' => 'Berkala']);
        $cek = CekKesehatan::where('user_id', $siswa->id)->firstOrFail();

        $this->actingAs($petugas)->put(route('petugas.cek-kesehatan.update', $cek), [
            'tinggi_badan' => 170,
            'berat_badan' => 65,
            'lingkar_perut' => 75,
            'lingkar_lengan' => 28,
            'status_kesehatan' => 'Sehat',
            'catatan_petugas' => 'Kondisi baik',
        ])->assertRedirect(route('petugas.cek-kesehatan.show', $cek));

        $this->assertSame(CekKesehatan::STATUS_SELESAI, $cek->fresh()->status);
        $this->assertEquals(22.49, $cek->fresh()->imt);
        $this->assertSame('Normal', $cek->fresh()->kategori_gizi);

        // Siswa cetak PDF & Excel setelah selesai
        $this->actingAs($siswa)->get(route('siswa.cek-kesehatan.cetak.pdf', $cek))->assertOk();
        $this->actingAs($siswa)->get(route('siswa.cek-kesehatan.cetak.excel', $cek))->assertOk();
        $this->actingAs($siswa)->get(route('siswa.cek-kesehatan.export.excel'))->assertOk();

        // PMR pendaftaran siswa
        $this->actingAs($siswa)->get(route('siswa.pmr.index'))->assertOk();
        $this->actingAs($siswa)->post(route('siswa.pmr.daftar'), [
            'alasan' => 'Ingin belajar pertolongan pertama dan membantu teman sekolah.',
        ])->assertRedirect();
        $this->actingAs($siswa)->post(route('siswa.pmr.daftar'), [
            'alasan' => 'Daftar kedua kali harus ditolak.',
        ])->assertSessionHas('error');

        // Agenda siswa: ikut & batal
        $agendaMendatang = AgendaKegiatan::create([
            'nama_agenda' => 'Pelatihan P3K',
            'tanggal' => now()->addDays(5)->toDateString(),
            'lokasi' => 'Ruang UKS',
        ]);
        $agendaLampau = AgendaKegiatan::create([
            'nama_agenda' => 'Sosialisasi Lalu',
            'tanggal' => now()->subDays(2)->toDateString(),
            'lokasi' => 'Lapangan',
        ]);

        $this->actingAs($siswa)->get(route('siswa.agenda.index'))->assertOk();
        $this->actingAs($siswa)->post(route('siswa.agenda.ikut', $agendaLampau))->assertSessionHas('error');
        $this->actingAs($siswa)->post(route('siswa.agenda.ikut', $agendaMendatang))->assertRedirect();
        $this->assertDatabaseHas('peserta_agenda', [
            'agenda_id' => $agendaMendatang->id,
            'user_id' => $siswa->id,
        ]);
        $this->actingAs($siswa)->delete(route('siswa.agenda.batal', $agendaMendatang))->assertRedirect();
        $this->assertDatabaseMissing('peserta_agenda', [
            'agenda_id' => $agendaMendatang->id,
            'user_id' => $siswa->id,
        ]);
    }

    public function test_petugas_full_crud_kunjungan_cek_kesehatan_obat_siswa_p3k_pmr_jadwal_agenda(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
        $siswaUser = $this->createSiswaUser();

        // Dashboard petugas
        $this->actingAs($petugas)->get(route('petugas.dashboard'))->assertOk();

        // CRUD Obat
        $this->actingAs($petugas)->get(route('petugas.obat.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.obat.create'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.obat.store'), [
            'nama_obat' => 'Ibuprofen',
            'stok' => 20,
            'satuan' => 'Tablet',
            'kadaluarsa' => now()->addMonths(6)->toDateString(),
        ])->assertRedirect(route('petugas.obat.index'));

        $obat = Obat::where('nama_obat', 'Ibuprofen')->firstOrFail();
        $this->actingAs($petugas)->get(route('petugas.obat.edit', $obat))->assertOk();
        $this->actingAs($petugas)->put(route('petugas.obat.update', $obat), [
            'nama_obat' => 'Ibuprofen 400mg',
            'stok' => 25,
            'satuan' => 'Tablet',
            'kadaluarsa' => now()->addMonths(6)->toDateString(),
        ])->assertRedirect(route('petugas.obat.index'));

        // Petugas Kunjungan create, store, status, cetak PDF, destroy
        $this->actingAs($petugas)->get(route('petugas.kunjungan.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.kunjungan.create'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.kunjungan.store'), [
            'user_id' => $siswaUser->id,
            'keluhan' => 'Keseleo ringan',
        ])->assertRedirect();

        $kunjungan = Kunjungan::where('user_id', $siswaUser->id)->firstOrFail();
        $this->actingAs($petugas)->patch(route('petugas.kunjungan.status', $kunjungan), [
            'status' => 'Istirahat',
        ])->assertRedirect();
        $this->assertSame('Istirahat', $kunjungan->fresh()->status);

        $this->actingAs($petugas)->put(route('petugas.kunjungan.update', $kunjungan), [
            'status' => 'Selesai',
            'diagnosa' => 'Sprain ringan',
            'tindakan' => 'Kompres dingin',
            'obat' => [['obat_id' => $obat->id, 'jumlah' => 2]],
        ])->assertRedirect();

        $this->assertSame(23, $obat->fresh()->stok);
        // Obat yang sudah pernah diberikan tidak boleh dihapus
        $this->actingAs($petugas)->delete(route('petugas.obat.destroy', $obat))->assertSessionHas('error');

        // Cetak surat keterangan kunjungan PDF
        $this->actingAs($petugas)->get(route('petugas.kunjungan.cetak', $kunjungan))->assertOk();

        // Hapus kunjungan mengembalikan stok obat
        $this->actingAs($petugas)->delete(route('petugas.kunjungan.destroy', $kunjungan))
            ->assertRedirect(route('petugas.kunjungan.index'));
        $this->assertSame(25, $obat->fresh()->stok);

        // Petugas Cek Kesehatan create, store, show, cetak PDF/Excel, destroy
        $this->actingAs($petugas)->get(route('petugas.cek-kesehatan.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.cek-kesehatan.create'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.cek-kesehatan.store'), [
            'user_id' => $siswaUser->id,
            'keperluan' => 'Screening Kelas',
            'tinggi_badan' => 165,
            'berat_badan' => 55,
            'status_kesehatan' => 'Sehat',
        ])->assertRedirect();

        $cek = CekKesehatan::where('user_id', $siswaUser->id)->firstOrFail();
        $this->actingAs($petugas)->get(route('petugas.cek-kesehatan.show', $cek))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.cek-kesehatan.cetak.pdf', $cek))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.cek-kesehatan.cetak.excel', $cek))->assertOk();
        $this->actingAs($petugas)->delete(route('petugas.cek-kesehatan.destroy', $cek))
            ->assertRedirect(route('petugas.cek-kesehatan.index'));

        // Transaksi Obat index
        $this->actingAs($petugas)->get(route('petugas.transaksi.index'))->assertOk();

        // CRUD Siswa oleh Petugas
        $this->actingAs($petugas)->get(route('petugas.siswa.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.siswa.create'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.siswa.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@example.com',
            'nis' => '87654321',
            'rayon' => 'Sukasari 2',
            'rombel' => 'DKV X-1',
            'jenis_kelamin' => 'Perempuan',
            'golongan_darah' => 'B',
        ])->assertRedirect(route('petugas.siswa.index'));

        $siswaBaru = Siswa::where('nis', '87654321')->firstOrFail();
        $this->assertTrue(Hash::check('87654321', $siswaBaru->user->password));
        $this->actingAs($petugas)->get(route('petugas.siswa.show', $siswaBaru))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.siswa.edit', $siswaBaru))->assertOk();
        $this->actingAs($petugas)->put(route('petugas.siswa.update', $siswaBaru), [
            'name' => 'Siswa Baru Edit',
            'email' => 'siswabaru@example.com',
            'nis' => '87654321',
            'rayon' => 'Sukasari 2',
            'rombel' => 'DKV X-2',
            'jenis_kelamin' => 'Perempuan',
            'golongan_darah' => 'AB',
        ])->assertRedirect(route('petugas.siswa.index'));
        $this->actingAs($petugas)->delete(route('petugas.siswa.destroy', $siswaBaru))
            ->assertRedirect(route('petugas.siswa.index'));
        $this->assertDatabaseMissing('users', ['email' => 'siswabaru@example.com']);

        // CRUD P3K
        $this->actingAs($petugas)->get(route('petugas.p3k.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.p3k.create'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.p3k.store'), [
            'nama_item' => 'Perban Steril',
            'kategori' => DataP3k::KATEGORI[0],
            'jumlah' => 15,
            'satuan' => 'Roll',
            'lokasi_simpan' => 'Kotak A',
            'alur_rujukan' => 'Puskesmas terdekat',
        ])->assertRedirect(route('petugas.p3k.index'));

        $p3k = DataP3k::where('nama_item', 'Perban Steril')->firstOrFail();
        $this->actingAs($petugas)->get(route('petugas.p3k.edit', $p3k))->assertOk();
        $this->actingAs($petugas)->put(route('petugas.p3k.update', $p3k), [
            'nama_item' => 'Perban Steril Besar',
            'kategori' => DataP3k::KATEGORI[0],
            'jumlah' => 10,
            'satuan' => 'Roll',
        ])->assertRedirect(route('petugas.p3k.index'));
        $this->actingAs($petugas)->delete(route('petugas.p3k.destroy', $p3k))
            ->assertRedirect(route('petugas.p3k.index'));

        // PMR Pendaftaran (terima & tolak), Anggota, & Jadwal Jaga
        $pendaftaran1 = PendaftaranPmr::create([
            'siswa_id' => $siswaUser->siswa->id,
            'alasan' => 'Siap aktif piket UKS.',
            'status' => 'Menunggu',
        ]);
        $siswa2 = $this->createSiswaUser();
        $pendaftaran2 = PendaftaranPmr::create([
            'siswa_id' => $siswa2->siswa->id,
            'alasan' => 'Ingin ikut PMR.',
            'status' => 'Menunggu',
        ]);

        $this->actingAs($petugas)->get(route('petugas.pmr.pendaftaran'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.pmr.terima', $pendaftaran1), [
            'jabatan' => 'Ketua',
            'angkatan' => '2026',
        ])->assertRedirect();
        $this->actingAs($petugas)->post(route('petugas.pmr.tolak', $pendaftaran2))->assertRedirect();

        $this->assertSame('Diterima', $pendaftaran1->fresh()->status);
        $this->assertSame('Ditolak', $pendaftaran2->fresh()->status);

        $anggota = AnggotaPmr::where('siswa_id', $siswaUser->siswa->id)->firstOrFail();
        $this->actingAs($petugas)->get(route('petugas.pmr.anggota'))->assertOk();
        $this->actingAs($petugas)->put(route('petugas.pmr.anggota.update', $anggota), [
            'jabatan' => 'Koordinator',
            'angkatan' => '2026',
        ])->assertRedirect();
        $this->assertSame('Koordinator', $anggota->fresh()->jabatan);

        // Jadwal Jaga CRUD
        $this->actingAs($petugas)->get(route('petugas.jadwal.index'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.jadwal.store'), [
            'anggota_pmr_id' => $anggota->id,
            'hari' => 'Senin',
            'jam_jaga' => JadwalJaga::JAM[0],
        ])->assertRedirect();
        // Duplikat jadwal ditolak
        $this->actingAs($petugas)->post(route('petugas.jadwal.store'), [
            'anggota_pmr_id' => $anggota->id,
            'hari' => 'Senin',
            'jam_jaga' => JadwalJaga::JAM[0],
        ])->assertSessionHas('error');

        $jadwal = JadwalJaga::where('anggota_pmr_id', $anggota->id)->firstOrFail();
        $this->actingAs($petugas)->put(route('petugas.jadwal.update', $jadwal), [
            'anggota_pmr_id' => $anggota->id,
            'hari' => 'Selasa',
            'jam_jaga' => JadwalJaga::JAM[1],
        ])->assertRedirect();
        $this->assertSame('Selasa', $jadwal->fresh()->hari);

        $this->actingAs($petugas)->delete(route('petugas.jadwal.destroy', $jadwal))->assertRedirect();
        $this->actingAs($petugas)->delete(route('petugas.pmr.anggota.destroy', $anggota))->assertRedirect();

        // Agenda Kegiatan CRUD & Peserta
        $this->actingAs($petugas)->get(route('petugas.agenda.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.agenda.create'))->assertOk();
        $this->actingAs($petugas)->post(route('petugas.agenda.store'), [
            'nama_agenda' => 'Senam Sehat',
            'tanggal' => now()->addDays(2)->toDateString(),
            'lokasi' => 'Lapangan',
            'keterangan' => 'Wajib diikuti',
        ])->assertRedirect();

        $agenda = AgendaKegiatan::where('nama_agenda', 'Senam Sehat')->firstOrFail();
        $this->actingAs($petugas)->get(route('petugas.agenda.show', $agenda))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.agenda.edit', $agenda))->assertOk();
        $this->actingAs($petugas)->put(route('petugas.agenda.update', $agenda), [
            'nama_agenda' => 'Senam Sehat Bersama',
            'tanggal' => now()->addDays(2)->toDateString(),
            'lokasi' => 'Lapangan Utama',
        ])->assertRedirect(route('petugas.agenda.show', $agenda));

        $this->actingAs($petugas)->post(route('petugas.agenda.peserta.tambah', $agenda), [
            'user_ids' => [$siswaUser->id],
        ])->assertRedirect();

        $peserta = PesertaAgenda::where('agenda_id', $agenda->id)->where('user_id', $siswaUser->id)->firstOrFail();
        $this->actingAs($petugas)->put(route('petugas.agenda.kehadiran', $agenda), [
            'kehadiran' => [$peserta->id => 'Hadir'],
        ])->assertRedirect();
        $this->assertSame('Hadir', $peserta->fresh()->status_kehadiran);

        $this->actingAs($petugas)->delete(route('petugas.agenda.peserta.hapus', [$agenda, $peserta]))->assertRedirect();
        $this->actingAs($petugas)->delete(route('petugas.agenda.destroy', $agenda))->assertRedirect(route('petugas.agenda.index'));
    }

    public function test_laporan_and_all_pdf_excel_exports(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
        $siswa = $this->createSiswaUser();

        $obat = Obat::create(['nama_obat' => 'Paracetamol', 'stok' => 10, 'satuan' => 'Tablet']);
        $kunjungan = Kunjungan::create([
            'user_id' => $siswa->id,
            'petugas_id' => $petugas->id,
            'keluhan' => 'Demam',
            'diagnosa' => 'Febris',
            'status' => 'Selesai',
            'date' => now(),
        ]);
        $kunjungan->detailObat()->create(['obat_id' => $obat->id, 'jumlah' => 2]);

        CekKesehatan::create([
            'user_id' => $siswa->id,
            'petugas_id' => $petugas->id,
            'tanggal_periksa' => now(),
            'keperluan' => 'Berkala',
            'tinggi_badan' => 168,
            'berat_badan' => 60,
            'imt' => 21.26,
            'kategori_gizi' => 'Normal',
            'status_kesehatan' => 'Sehat',
            'status' => CekKesehatan::STATUS_SELESAI,
        ]);

        $this->actingAs($petugas)->get(route('petugas.laporan.index'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.kunjungan.excel'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.kunjungan.pdf'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.obat.excel'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.obat.pdf'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.transaksi.excel'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.transaksi.pdf'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.cek-kesehatan.excel'))->assertOk();
        $this->actingAs($petugas)->get(route('petugas.laporan.cek-kesehatan.pdf'))->assertOk();
    }

    public function test_pmr_switch_role_mode_during_and_outside_piket(): void
    {
        $siswa = $this->createSiswaUser();
        $anggota = AnggotaPmr::create([
            'siswa_id' => $siswa->siswa->id,
            'jabatan' => 'Anggota',
            'angkatan' => '2026',
        ]);
        JadwalJaga::create([
            'anggota_pmr_id' => $anggota->id,
            'hari' => 'Senin',
            'jam_jaga' => '07.00 - 10.00',
        ]);

        // Di luar piket (Selasa 08:00 WIB)
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00', 'Asia/Jakarta'));
        $this->actingAs($siswa)->post(route('switch-mode'), ['mode' => 'petugas'])
            ->assertSessionHas('error');

        // Saat piket aktif (Senin 08:00 WIB)
        Carbon::setTestNow(Carbon::parse('2026-11-30 08:00:00', 'Asia/Jakarta'));
        $this->actingAs($siswa)->post(route('switch-mode'), ['mode' => 'petugas'])
            ->assertRedirect(route('petugas.dashboard'));

        // Kembali ke mode siswa
        $this->actingAs($siswa)->post(route('switch-mode'), ['mode' => 'siswa'])
            ->assertRedirect(route('siswa.dashboard'));
    }
}
