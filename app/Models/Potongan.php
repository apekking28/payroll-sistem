<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Potongan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'potongan';

    // Field yang boleh diisi massal
    protected $fillable = [
        'nama_potongan',
        'jumlah',
    ];

    /**
     * Satu potongan dapat digunakan di banyak penggajian.
     */
    public function penggajianPotongan()
    {
        return $this->hasMany(PenggajianPotongan::class);
    }
}
