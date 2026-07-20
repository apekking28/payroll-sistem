<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel penggajian_tunjangan.
     * Tabel pivot yang menyimpan detail tunjangan untuk setiap transaksi penggajian.
     * Nilai jumlah disimpan sebagai snapshot agar tidak berubah jika master tunjangan diedit.
     */
    public function up(): void
    {
        Schema::create('penggajian_tunjangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penggajian_id')->constrained('penggajian')->onDelete('cascade');
            $table->foreignId('tunjangan_id')->constrained('tunjangan')->onDelete('restrict');
            $table->decimal('jumlah', 15, 2); // snapshot jumlah saat transaksi
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel penggajian_tunjangan.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian_tunjangan');
    }
};
