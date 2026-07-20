<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'departemen';

    // Field yang boleh diisi massal
    protected $fillable = [
        'nama_departemen',
    ];

    /**
     * Satu departemen dapat memiliki banyak pegawai.
     */
    public function pegawai()
    {
        return $this->hasMany(Pegawai::class);
    }
}
