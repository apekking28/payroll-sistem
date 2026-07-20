<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel departemen.
     * Menyimpan data departemen / divisi dalam perusahaan.
     */
    public function up(): void
    {
        Schema::create('departemen', function (Blueprint $table) {
            $table->id();
            $table->string('nama_departemen', 100);
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel departemen.
     */
    public function down(): void
    {
        Schema::dropIfExists('departemen');
    }
};
