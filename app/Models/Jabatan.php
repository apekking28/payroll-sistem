<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'jabatan';

    // Field yang boleh diisi massal (mass assignment)
    protected $fillable = [
        'nama_jabatan',
        'gaji_pokok',
    ];

    /**
     * Satu jabatan dapat dimiliki oleh banyak pegawai.
     */
    public function pegawai()
    {
        return $this->hasMany(Pegawai::class);
    }
}
