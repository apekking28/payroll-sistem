<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\Departemen;
use App\Models\Penggajian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard dengan statistik.
     */
    public function index()
    {
        $totalPegawai = Pegawai::count();
        $totalJabatan = Jabatan::count();
        $totalDepartemen = Departemen::count();
        $totalPenggajianBulanIni = Penggajian::where('periode_bulan', date('n'))
                                            ->where('periode_tahun', date('Y'))
                                            ->sum('total_gaji');

        return view('dashboard.index', compact(
            'totalPegawai',
            'totalJabatan',
            'totalDepartemen',
            'totalPenggajianBulanIni'
        ));
    }
}
