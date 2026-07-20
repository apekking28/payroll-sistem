<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Departemen;

class DepartemenIntegrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji coba Integrasi: Memastikan halaman Departemen 
     * terlindungi autentikasi dan form CRUD berfungsi dari ujung ke ujung.
     */
    public function test_hanya_user_login_bisa_akses_departemen()
    {
        // Assert dilarang masuk kalau belum login (Redirect ke login)
        $response = $this->get('/departemen');
        $response->assertRedirect('/login');
        
        // Buat user dummy dan login (Arrange & Act)
        $user = User::factory()->create();
        
        // Assert sukses setelah login (Assert)
        $response = $this->actingAs($user)->get('/departemen');
        $response->assertStatus(200);
    }

    public function test_user_bisa_menambahkan_departemen_baru()
    {
        $user = User::factory()->create();

        // Simulasi submit form (Integration)
        $response = $this->actingAs($user)->post('/departemen', [
            'nama_departemen' => 'Divisi Pemasaran'
        ]);

        // Memastikan dialihkan kembali ke index tanpa error
        $response->assertRedirect(route('departemen.index'));
        $response->assertSessionHasNoErrors();

        // Memastikan data benar-benar masuk ke database
        $this->assertDatabaseHas('departemen', [
            'nama_departemen' => 'Divisi Pemasaran'
        ]);
    }
}
