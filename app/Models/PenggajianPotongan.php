<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenggajianPotongan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'penggajian_potongan';

    // Field yang boleh diisi massal
    protected $fillable = [
        'penggajian_id',
        'potongan_id',
        'jumlah',
    ];

    /**
     * Detail potongan ini milik satu penggajian.
     */
    public function penggajian()
    {
        return $this->belongsTo(Penggajian::class);
    }

    /**
     * Detail potongan ini merujuk ke satu jenis potongan.
     */
    public function potongan()
    {
        return $this->belongsTo(Potongan::class);
    }
}
