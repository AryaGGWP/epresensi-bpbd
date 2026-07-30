<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_bisa_diakses_dengan_normal()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_pegawai_sukses_login_dengan_kredensial_yang_benar()
    {
        // Sesuaikan dengan struktur tabel pegawais asli lu
        $pegawai = Pegawai::create([
            'nama' => 'Harry Kane',
            'nik' => '1234567890',
            'no_hp' => '081234567890',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'identifier' => '1234567890', // Pake NIK karena nggak ada kolom username
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('pegawai.dashboard'));
        $this->assertAuthenticatedAs($pegawai, 'pegawai');
    }

    public function test_pegawai_gagal_login_jika_salah_password()
    {
        $pegawai = Pegawai::create([
            'nama' => 'Harry Kane',
            'nik' => '1234567890',
            'no_hp' => '081234567890',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'identifier' => '1234567890',
            'password' => 'passwordsalahbos',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest('pegawai');
    }

    public function test_pegawai_gagal_login_jika_nik_tidak_terdaftar()
    {
        $response = $this->post('/login', [
            'identifier' => '9999999999',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest('pegawai');
    }

    public function test_pegawai_sukses_melakukan_logout()
    {
        $pegawai = Pegawai::create([
            'nama' => 'Harry Kane',
            'nik' => '1234567890',
            'no_hp' => '081234567890',
            'password' => bcrypt('password123'),
        ]);

        $this->actingAs($pegawai, 'pegawai');
        $response = $this->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest('pegawai');
    }
}