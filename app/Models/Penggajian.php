<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penggajian extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'penggajian';

    // Field yang boleh diisi massal
    protected $fillable = [
        'pegawai_id',
        'periode_bulan',
        'periode_tahun',
        'jumlah_hadir',
        'jumlah_alpa',
        'jumlah_lembur',
        'upah_lembur',
        'potongan_absen',
        'gaji_pokok',
        'total_tunjangan',
        'total_potongan',
        'total_gaji',
        'keterangan',
    ];

    /**
     * Penggajian dimiliki oleh satu pegawai.
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    /**
     * Penggajian memiliki banyak detail tunjangan.
     */
    public function tunjangan()
    {
        return $this->hasMany(PenggajianTunjangan::class);
    }

    /**
     * Penggajian memiliki banyak detail potongan.
     */
    public function potongan()
    {
        return $this->hasMany(PenggajianPotongan::class);
    }
}
