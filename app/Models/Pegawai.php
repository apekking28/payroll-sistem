<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'pegawai';

    // Field yang boleh diisi massal
    protected $fillable = [
        'nip',
        'nama_pegawai',
        'jabatan_id',
        'departemen_id',
        'jenis_kelamin',
        'tanggal_masuk',
        'status',
    ];

    /**
     * Pegawai memiliki satu jabatan.
     */
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    /**
     * Pegawai berada dalam satu departemen.
     */
    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }

    /**
     * Satu pegawai dapat memiliki banyak catatan penggajian.
     */
    public function penggajian()
    {
        return $this->hasMany(Penggajian::class);
    }
}
