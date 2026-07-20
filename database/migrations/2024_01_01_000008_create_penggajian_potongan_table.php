<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel penggajian_potongan.
     * Tabel pivot yang menyimpan detail potongan untuk setiap transaksi penggajian.
     * Nilai jumlah disimpan sebagai snapshot agar tidak berubah jika master potongan diedit.
     */
    public function up(): void
    {
        Schema::create('penggajian_potongan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penggajian_id')->constrained('penggajian')->onDelete('cascade');
            $table->foreignId('potongan_id')->constrained('potongan')->onDelete('restrict');
            $table->decimal('jumlah', 15, 2); // snapshot jumlah saat transaksi
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel penggajian_potongan.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian_potongan');
    }
};
