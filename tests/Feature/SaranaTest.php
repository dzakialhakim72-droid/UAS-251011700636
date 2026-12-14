<?php

namespace Tests\Feature;

use App\Models\Sarana;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaranaTest extends TestCase
{
    use RefreshDatabase;

    private function sarana(array $o = []): Sarana
    {
        return Sarana::create($o + ['gambar' => 'x.jpg', 'nama_sarana' => 'Meja', 'jenis' => 'Furnitur', 'kondisi' => 'Baik', 'lokasi' => 'Dapur Utama', 'jumlah' => 1]);
    }

    private function masuk(): void
    {
        $u = User::create(['name' => 'Admin', 'username' => 'admin', 'password' => 'rahasia123']);
        $this->withSession(['admin_id' => $u->id, 'admin_name' => 'Admin']);
    }

    public function test_halaman_publik_terbuka_tanpa_login(): void
    {
        $s = $this->sarana();
        $this->get('/')->assertOk();
        $this->get('/sarana')->assertOk()->assertSee('Meja');
        $this->get('/sarana/' . $s->id_sarana)->assertOk();
    }

    public function test_admin_butuh_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/sarana')->assertRedirect('/login');
        $this->get('/admin/sarana/laporan')->assertRedirect('/login');
    }

    public function test_login_pakai_username(): void
    {
        User::create(['name' => 'Admin', 'username' => 'admin', 'password' => 'rahasia123']);
        $this->post('/login', ['username' => 'admin', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->post('/login', ['username' => 'admin', 'password' => 'rahasia123'])->assertRedirect('/admin');
    }

    public function test_validasi_form_kosong(): void
    {
        $this->masuk();
        $this->post('/admin/sarana', [])->assertSessionHasErrors(['nama_sarana', 'jenis', 'kondisi', 'lokasi', 'jumlah', 'gambar']);
    }

    public function test_update_dan_hapus(): void
    {
        $this->masuk();
        $s = $this->sarana();
        $this->put('/admin/sarana/' . $s->id_sarana, ['nama_sarana' => 'Meja Baru', 'jenis' => 'Furnitur', 'kondisi' => 'Rusak Ringan', 'lokasi' => 'Dapur Utama', 'jumlah' => 3])
            ->assertRedirect('/admin/sarana');
        $this->assertDatabaseHas('sarana', ['nama_sarana' => 'Meja Baru', 'kondisi' => 'Rusak Ringan']);
        $this->delete('/admin/sarana/' . $s->id_sarana)->assertRedirect('/admin/sarana');
        $this->assertDatabaseMissing('sarana', ['id_sarana' => $s->id_sarana]);
    }

    public function test_export_pdf(): void
    {
        $this->masuk();
        $this->sarana();
        $this->get('/admin/sarana/laporan')->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
