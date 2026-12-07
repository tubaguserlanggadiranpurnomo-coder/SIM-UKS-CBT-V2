<?php

namespace Tests\Feature;

use App\Models\AnggotaPmr;
use App\Models\JadwalJaga;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_siswa_can_register_and_creates_siswa_profile(): void
    {
        $response = $this->post('/register', [
            'role' => User::ROLE_SISWA,
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'nis' => '12345678',
            'rayon' => 'Cicurug 1',
            'rombel' => 'PPLG XII-1',
            'jenis_kelamin' => 'Laki-laki',
            'golongan_darah' => 'O',
        ]);

        $response->assertRedirect(route('siswa.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'budi@example.com', 'role' => User::ROLE_SISWA]);
        $this->assertDatabaseHas('siswa', ['nis' => '12345678']);
    }

    public function test_petugas_registration_requires_valid_code(): void
    {
        config(['uks.kode_pendaftaran' => 'KODE-RAHASIA']);

        $bad = $this->post('/register', [
            'role' => User::ROLE_PETUGAS,
            'name' => 'Petugas Satu',
            'email' => 'petugas1@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'kode_pendaftaran' => 'SALAH',
        ]);

        $bad->assertSessionHasErrors('kode_pendaftaran');
        $this->assertDatabaseMissing('users', ['email' => 'petugas1@example.com']);

        $good = $this->post('/register', [
            'role' => User::ROLE_PETUGAS,
            'name' => 'Petugas Satu',
            'email' => 'petugas1@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'kode_pendaftaran' => 'KODE-RAHASIA',
        ]);

        $good->assertRedirect(route('petugas.dashboard'));
        $this->assertDatabaseHas('users', ['email' => 'petugas1@example.com', 'role' => User::ROLE_PETUGAS]);
    }

    public function test_register_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/register', []);
        }

        $this->post('/register', [])->assertStatus(429);
    }

    public function test_siswa_biasa_cannot_access_petugas_or_admin_routes(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_SISWA]);

        $this->actingAs($user)->get(route('petugas.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_pmr_member_can_access_petugas_only_during_active_piket_and_cannot_access_p3k(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_SISWA]);
        $siswa = Siswa::create([
            'user_id' => $user->id,
            'nis' => '99887766',
            'rayon' => 'Sukasari 1',
            'rombel' => 'TJKT XI-2',
            'jenis_kelamin' => 'Perempuan',
        ]);
        $anggota = AnggotaPmr::create([
            'siswa_id' => $siswa->id,
            'jabatan' => 'Anggota',
            'angkatan' => '2026',
        ]);
        JadwalJaga::create([
            'anggota_pmr_id' => $anggota->id,
            'hari' => 'Senin',
            'jam_jaga' => '07.00 - 10.00',
        ]);

        // Di luar jam piket (Selasa 08:00 WIB) -> diarahkan ke siswa.pmr.index
        Carbon::setTestNow(Carbon::parse('2026-12-01 08:00:00', 'Asia/Jakarta'));
        $this->actingAs($user)->get(route('petugas.kunjungan.index'))->assertRedirect(route('siswa.pmr.index'));

        // Saat jam piket aktif (Senin 08:00 WIB) -> boleh akses operasional kunjungan, tapi dilarang akses P3K
        Carbon::setTestNow(Carbon::parse('2026-11-30 08:00:00', 'Asia/Jakarta'));
        $this->actingAs($user)->get(route('petugas.kunjungan.index'))->assertOk();
        $this->actingAs($user)->get(route('petugas.p3k.index'))->assertForbidden();
    }
}
