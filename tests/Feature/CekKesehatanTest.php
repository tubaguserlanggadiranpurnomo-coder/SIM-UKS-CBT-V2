<?php

namespace Tests\Feature;

use App\Models\CekKesehatan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CekKesehatanTest extends TestCase
{
    use RefreshDatabase;

    public function test_hitung_imt_dan_kategori_gizi(): void
    {
        $normal = CekKesehatan::hitungImt(170, 65);
        $this->assertEquals(22.49, $normal['imt']);
        $this->assertSame('Normal', $normal['kategori_gizi']);

        $kurus = CekKesehatan::hitungImt(170, 48);
        $this->assertSame('Kurus', $kurus['kategori_gizi']);

        $obesitas = CekKesehatan::hitungImt(160, 85);
        $this->assertSame('Obesitas', $obesitas['kategori_gizi']);
    }

    public function test_siswa_hanya_dapat_mengakses_milik_sendiri_dan_cetak_setelah_selesai(): void
    {
        $siswa1 = User::factory()->create(['role' => User::ROLE_SISWA]);
        $siswa2 = User::factory()->create(['role' => User::ROLE_SISWA]);

        foreach ([$siswa1, $siswa2] as $idx => $u) {
            Siswa::create([
                'user_id' => $u->id,
                'nis' => '1000000'.$idx,
                'rayon' => 'Ciawi 1',
                'rombel' => 'PPLG X-1',
                'jenis_kelamin' => 'Laki-laki',
            ]);
        }

        $cekMilikSiswa1 = CekKesehatan::create([
            'user_id' => $siswa1->id,
            'keperluan' => 'Berkala',
            'status' => CekKesehatan::STATUS_MENUNGGU,
            'tanggal_periksa' => now(),
        ]);

        // Siswa 2 tidak boleh melihat atau mencetak milik Siswa 1
        $this->actingAs($siswa2)->get(route('siswa.cek-kesehatan.show', $cekMilikSiswa1))->assertForbidden();

        // Siswa 1 belum boleh mencetak PDF sebelum status Selesai
        $this->actingAs($siswa1)->get(route('siswa.cek-kesehatan.cetak.pdf', $cekMilikSiswa1))->assertForbidden();
    }
}
