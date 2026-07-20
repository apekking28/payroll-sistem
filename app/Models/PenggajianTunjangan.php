<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenggajianTunjangan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'penggajian_tunjangan';

    // Field yang boleh diisi massal
    protected $fillable = [
        'penggajian_id',
        'tunjangan_id',
        'jumlah',
    ];

    /**
     * Detail tunjangan ini milik satu penggajian.
     */
    public function penggajian()
    {
        return $this->belongsTo(Penggajian::class);
    }

    /**
     * Detail tunjangan ini merujuk ke satu jenis tunjangan.
     */
    public function tunjangan()
    {
        return $this->belongsTo(Tunjangan::class);
    }
}
