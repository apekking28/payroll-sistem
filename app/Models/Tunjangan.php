<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tunjangan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'tunjangan';

    // Field yang boleh diisi massal
    protected $fillable = [
        'nama_tunjangan',
        'jumlah',
    ];

    /**
     * Satu tunjangan dapat digunakan di banyak penggajian.
     */
    public function penggajianTunjangan()
    {
        return $this->hasMany(PenggajianTunjangan::class);
    }
}
