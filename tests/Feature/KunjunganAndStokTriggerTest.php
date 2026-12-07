<?php

namespace Tests\Feature;

use App\Models\DetailPemberianObat;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KunjunganAndStokTriggerTest extends TestCase
{
    use RefreshDatabase;

    private function createSiswaUser(): User
    {
        $user = User::factory()->create(['role' => User::ROLE_SISWA]);
        Siswa::create([
            'user_id' => $user->id,
            'nis' => (string) fake()->unique()->numerify('########'),
            'rayon' => 'Tajur 1',
            'rombel' => 'PPLG XI-1',
            'jenis_kelamin' => 'Laki-laki',
        ]);

        return $user;
    }

    public function test_siswa_can_submit_and_cancel_pending_kunjungan(): void
    {
        $siswa = $this->createSiswaUser();

        $this->actingAs($siswa)->post(route('siswa.kunjungan.store'), [
            'keluhan' => 'Pusing dan mual',
        ])->assertRedirect();

        $kunjungan = Kunjungan::where('user_id', $siswa->id)->firstOrFail();
        $this->assertSame('Menunggu Validasi', $kunjungan->status);

        $this->actingAs($siswa)->delete(route('siswa.kunjungan.batal', $kunjungan))->assertRedirect();
        $this->assertDatabaseMissing('kunjungan', ['id' => $kunjungan->id]);
    }

    public function test_pemberian_dan_pembatalan_obat_memicu_trigger_stok(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
        $siswa = $this->createSiswaUser();

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'stok' => 10,
            'satuan' => 'Tablet',
        ]);

        $kunjungan = Kunjungan::create([
            'user_id' => $siswa->id,
            'keluhan' => 'Demam',
            'status' => 'Diperiksa',
            'date' => now(),
        ]);

        // Berikan 3 tablet -> stok berkurang menjadi 7 & tercatat transaksi keluar
        $this->actingAs($petugas)->put(route('petugas.kunjungan.update', $kunjungan), [
            'status' => 'Selesai',
            'diagnosa' => 'Demam ringan',
            'tindakan' => 'Istirahat dan minum obat',
            'obat' => [
                ['obat_id' => $obat->id, 'jumlah' => 3],
            ],
        ])->assertRedirect(route('petugas.kunjungan.show', $kunjungan));

        $this->assertSame(7, $obat->fresh()->stok);
        $this->assertDatabaseHas('transaksi_obat', [
            'obat_id' => $obat->id,
            'jenis_transaksi' => 'keluar',
            'jumlah' => 3,
        ]);

        // Batalkan pemberian obat -> stok kembali menjadi 10 & tercatat transaksi masuk (retur)
        $detail = DetailPemberianObat::where('kunjungan_id', $kunjungan->id)->firstOrFail();
        $this->actingAs($petugas)->delete(route('petugas.kunjungan.obat.hapus', [$kunjungan, $detail]))
            ->assertRedirect();

        $this->assertSame(10, $obat->fresh()->stok);
        $this->assertDatabaseHas('transaksi_obat', [
            'obat_id' => $obat->id,
            'jenis_transaksi' => 'masuk',
            'jumlah' => 3,
        ]);
    }

    public function test_pemberian_obat_melebihi_stok_ditolak_dan_dirollback(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
        $siswa = $this->createSiswaUser();

        $obat = Obat::create([
            'nama_obat' => 'Antasida',
            'stok' => 2,
            'satuan' => 'Tablet',
        ]);

        $kunjungan = Kunjungan::create([
            'user_id' => $siswa->id,
            'keluhan' => 'Maag',
            'status' => 'Diperiksa',
            'date' => now(),
        ]);

        $response = $this->actingAs($petugas)->put(route('petugas.kunjungan.update', $kunjungan), [
            'status' => 'Selesai',
            'diagnosa' => 'Gastritis',
            'obat' => [
                ['obat_id' => $obat->id, 'jumlah' => 5],
            ],
        ]);

        $response->assertSessionHasErrors('obat');
        $this->assertSame(2, $obat->fresh()->stok);
        $this->assertSame('Diperiksa', $kunjungan->fresh()->status);
    }

    public function test_transaksi_obat_manual_mengubah_stok_dan_menolak_stok_kurang(): void
    {
        $petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
        $obat = Obat::create([
            'nama_obat' => 'Vitamin C',
            'stok' => 5,
            'satuan' => 'Tablet',
        ]);

        // Transaksi masuk 10 -> stok menjadi 15
        $this->actingAs($petugas)->post(route('petugas.transaksi.store'), [
            'obat_id' => $obat->id,
            'jenis_transaksi' => 'masuk',
            'jumlah' => 10,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Restok',
        ])->assertRedirect();

        $this->assertSame(15, $obat->fresh()->stok);

        // Transaksi keluar 4 -> stok menjadi 11
        $this->actingAs($petugas)->post(route('petugas.transaksi.store'), [
            'obat_id' => $obat->id,
            'jenis_transaksi' => 'keluar',
            'jumlah' => 4,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Pemakaian',
        ])->assertRedirect();

        $this->assertSame(11, $obat->fresh()->stok);

        // Transaksi keluar 20 (melebihi stok) -> ditolak, stok tetap 11
        $this->actingAs($petugas)->post(route('petugas.transaksi.store'), [
            'obat_id' => $obat->id,
            'jenis_transaksi' => 'keluar',
            'jumlah' => 20,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Melebihi stok',
        ])->assertSessionHas('error');

        $this->assertSame(11, $obat->fresh()->stok);
    }
}
