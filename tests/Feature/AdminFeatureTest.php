<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Admin; // Pake model Admin, karena tabelnya admins
use App\Models\Pegawai;
use App\Models\Schedule;

class AdminFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Cuma butuh username dan password sesuai gambar lu
        $this->admin = Admin::create([
            'username' => 'admin_bpbd',
            'password' => bcrypt('password'),
        ]);
    }

    public function test_admin_bisa_melihat_monitor_presensi_harian()
    {
        $this->actingAs($this->admin, 'admin');
        
        $response = $this->get(route('admin.presences.index'));
        
        $response->assertStatus(200);
        $response->assertViewHas('schedules');
        $response->assertViewHas('stats');
    }

    public function test_fitur_search_pada_monitor_presensi_berfungsi_akurat()
    {
        $this->actingAs($this->admin, 'admin');

        $budiman = Pegawai::create(['nama' => 'Budiman', 'nik' => '999111', 'no_hp' => '081', 'password' => '123']);
        $wanda = Pegawai::create(['nama' => 'Wanda Putra', 'nik' => '999222', 'no_hp' => '082', 'password' => '123']);

        // FIX: Bikin jadwal buat mereka hari ini biar muncul di tabel monitor
        Schedule::create(['pegawai_id' => $budiman->id, 'tanggal' => date('Y-m-d')]);
        Schedule::create(['pegawai_id' => $wanda->id, 'tanggal' => date('Y-m-d')]);

        $response = $this->get(route('admin.presences.index', ['search' => 'Wanda']));

        $response->assertStatus(200);
        $response->assertSee('Wanda Putra');
        $response->assertDontSee('Budiman'); 
    }

    public function test_admin_bisa_mengubah_status_presensi_pegawai_menjadi_sakit()
    {
        $this->actingAs($this->admin, 'admin');

        $pegawai = Pegawai::create(['nama' => 'Bimo', 'nik' => '111', 'no_hp' => '083', 'password' => '123']);
        $jadwal = Schedule::create([
            'pegawai_id' => $pegawai->id,
            'tanggal' => now()->format('Y-m-d'),
            'status_kehadiran' => 'Hadir'
        ]);

        $response = $this->putJson(route('admin.presences.update-status'), [
            'schedule_id' => $jadwal->id,
            'status_kehadiran' => 'Sakit'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('presences', [
            'schedule_id' => $jadwal->id,
            'status_kehadiran' => 'Sakit'
        ]);
    }

    public function test_admin_bisa_menghapus_atau_reset_jadwal_sebulan_penuh()
    {
        $this->actingAs($this->admin, 'admin');

        $response = $this->post(route('admin.schedules.reset'), [
            'month' => 7,
            'year' => 2026,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }
}