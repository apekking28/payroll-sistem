<?php

namespace App\Http\Controllers;

use App\Models\Penggajian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan form laporan dan hasil filter.
     */
    public function index(Request $request)
    {
        $bulan = $request->query('bulan', date('n'));
        $tahun = $request->query('tahun', date('Y'));

        $query = Penggajian::with(['pegawai.jabatan', 'pegawai.departemen']);

        if ($bulan) {
            $query->where('periode_bulan', $bulan);
        }
        
        if ($tahun) {
            $query->where('periode_tahun', $tahun);
        }

        $penggajian = $query->orderBy('id', 'desc')->get();

        $totalGajiPokok = $penggajian->sum('gaji_pokok');
        $totalTunjangan = $penggajian->sum('total_tunjangan');
        $totalPotongan = $penggajian->sum('total_potongan');
        $totalBersih = $penggajian->sum('total_gaji');

        return view('laporan.index', compact(
            'penggajian',
            'bulan',
            'tahun',
            'totalGajiPokok',
            'totalTunjangan',
            'totalPotongan',
            'totalBersih'
        ));
    }
}
