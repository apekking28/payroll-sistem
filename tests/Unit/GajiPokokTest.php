<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Jabatan;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GajiPokokTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji coba Unit: Memastikan model Jabatan dapat menyimpan
     * dan mengembalikan nilai gaji pokok yang benar.
     */
    public function test_format_gaji_pokok_valid()
    {
        // Persiapan Data (Arrange)
        $jabatan = Jabatan::create([
            'nama_jabatan' => 'Asisten Manajer',
            'gaji_pokok' => 8500000
        ]);

        // Eksekusi (Act)
        $gajiDiDatabase = $jabatan->gaji_pokok;

        // Validasi (Assert)
        $this->assertEquals(8500000, $gajiDiDatabase);
        $this->assertIsNumeric($gajiDiDatabase);
    }
}
