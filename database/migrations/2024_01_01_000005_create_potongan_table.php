<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel potongan.
     * Menyimpan master data jenis-jenis potongan gaji yang tersedia.
     */
    public function up(): void
    {
        Schema::create('potongan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_potongan', 100);
            $table->decimal('jumlah', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel potongan.
     */
    public function down(): void
    {
        Schema::dropIfExists('potongan');
    }
};
