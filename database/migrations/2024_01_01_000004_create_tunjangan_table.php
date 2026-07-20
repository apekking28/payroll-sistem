<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel tunjangan.
     * Menyimpan master data jenis-jenis tunjangan yang tersedia.
     */
    public function up(): void
    {
        Schema::create('tunjangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tunjangan', 100);
            $table->decimal('jumlah', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel tunjangan.
     */
    public function down(): void
    {
        Schema::dropIfExists('tunjangan');
    }
};
