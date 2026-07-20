<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel penggajian.
     * Menyimpan transaksi penggajian per pegawai per periode (bulan/tahun).
     * Nilai gaji_pokok, total_tunjangan, total_potongan, dan total_gaji
     * disimpan sebagai snapshot agar data historis tidak berubah.
     */
    public function up(): void
    {
        Schema::create('penggajian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai')->onDelete('restrict');
            $table->tinyInteger('periode_bulan'); // 1-12
            $table->year('periode_tahun');
            
            // Komponen Absensi & Lembur
            $table->integer('jumlah_hadir')->default(0);
            $table->integer('jumlah_alpa')->default(0);
            $table->integer('jumlah_lembur')->default(0); // dalam jam
            $table->decimal('upah_lembur', 15, 2)->default(0);
            $table->decimal('potongan_absen', 15, 2)->default(0);

            $table->decimal('gaji_pokok', 15, 2);
            $table->decimal('total_tunjangan', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->decimal('total_gaji', 15, 2);        // hasil akhir
            $table->text('keterangan')->nullable();
            $table->timestamps();

            // Satu pegawai hanya boleh satu kali penggajian per periode
            $table->unique(['pegawai_id', 'periode_bulan', 'periode_tahun']);
        });
    }

    /**
     * Hapus tabel penggajian.
     */
    public function down(): void
    {
        Schema::dropIfExists('penggajian');
    }
};
