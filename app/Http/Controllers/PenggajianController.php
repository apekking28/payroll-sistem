<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Tunjangan;
use App\Models\Potongan;
use App\Models\Penggajian;
use App\Models\PenggajianTunjangan;
use App\Models\PenggajianPotongan;
use App\Http\Requests\PenggajianRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenggajianController extends Controller
{
    /**
     * Menampilkan daftar transaksi penggajian.
     */
    public function index()
    {
        $penggajian = Penggajian::with(['pegawai'])->orderBy('id', 'desc')->get();
        return view('penggajian.index', compact('penggajian'));
    }

    /**
     * Menampilkan form transaksi penggajian baru.
     */
    public function create()
    {
        // Hanya tampilkan pegawai yang aktif
        $pegawai = Pegawai::where('status', 'aktif')->get();
        $tunjangan = Tunjangan::all();
        $potongan = Potongan::all();
        
        return view('penggajian.create', compact('pegawai', 'tunjangan', 'potongan'));
    }

    /**
     * Menyimpan transaksi penggajian.
     * Menggunakan DB Transaction untuk memastikan integritas data.
     */
    public function store(PenggajianRequest $request)
    {
        $validated = $request->validated();
        
        // Cek apakah pegawai ini sudah digaji di periode yang sama
        $sudahDigaji = Penggajian::where('pegawai_id', $validated['pegawai_id'])
            ->where('periode_bulan', $validated['periode_bulan'])
            ->where('periode_tahun', $validated['periode_tahun'])
            ->exists();
            
        if ($sudahDigaji) {
            return back()->with('error', 'Pegawai ini sudah menerima gaji untuk periode yang dipilih!')->withInput();
        }

        try {
            DB::beginTransaction();

            // 1. Ambil data pegawai dan gaji pokok jabatannya
            $pegawai = Pegawai::with('jabatan')->findOrFail($validated['pegawai_id']);
            $gajiPokok = $pegawai->jabatan->gaji_pokok;

            // 2. Hitung total tunjangan (berdasarkan array tunjangan_ids yang dipilih)
            $totalTunjangan = 0;
            $tunjanganData = [];
            if (!empty($validated['tunjangan_ids'])) {
                $tunjangans = Tunjangan::whereIn('id', $validated['tunjangan_ids'])->get();
                foreach ($tunjangans as $t) {
                    $totalTunjangan += $t->jumlah;
                    $tunjanganData[] = [
                        'tunjangan_id' => $t->id,
                        'jumlah' => $t->jumlah
                    ];
                }
            }

            // 3. Hitung total potongan (berdasarkan array potongan_ids yang dipilih)
            $totalPotongan = 0;
            $potonganData = [];
            if (!empty($validated['potongan_ids'])) {
                $potongans = Potongan::whereIn('id', $validated['potongan_ids'])->get();
                foreach ($potongans as $p) {
                    $totalPotongan += $p->jumlah;
                    $potonganData[] = [
                        'potongan_id' => $p->id,
                        'jumlah' => $p->jumlah
                    ];
                }
            }

            // 4. Hitung Absensi & Lembur
            $upahLemburPerJam = 50000;
            $potonganAlpaPerHari = 100000;

            $upahLembur = $validated['jumlah_lembur'] * $upahLemburPerJam;
            $potonganAbsen = $validated['jumlah_alpa'] * $potonganAlpaPerHari;

            // 5. Hitung gaji bersih
            // Total = Gaji Pokok + Total Tunjangan Master + Upah Lembur - Total Potongan Master - Potongan Alpa
            $totalGaji = $gajiPokok + $totalTunjangan + $upahLembur - $totalPotongan - $potonganAbsen;

            // 6. Simpan ke tabel penggajian
            $penggajian = Penggajian::create([
                'pegawai_id' => $validated['pegawai_id'],
                'periode_bulan' => $validated['periode_bulan'],
                'periode_tahun' => $validated['periode_tahun'],
                'jumlah_hadir' => $validated['jumlah_hadir'],
                'jumlah_alpa' => $validated['jumlah_alpa'],
                'jumlah_lembur' => $validated['jumlah_lembur'],
                'upah_lembur' => $upahLembur,
                'potongan_absen' => $potonganAbsen,
                'gaji_pokok' => $gajiPokok,
                'total_tunjangan' => $totalTunjangan,
                'total_potongan' => $totalPotongan,
                'total_gaji' => $totalGaji,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // 6. Simpan detail ke tabel penggajian_tunjangan
            foreach ($tunjanganData as $td) {
                PenggajianTunjangan::create([
                    'penggajian_id' => $penggajian->id,
                    'tunjangan_id' => $td['tunjangan_id'],
                    'jumlah' => $td['jumlah']
                ]);
            }

            // 7. Simpan detail ke tabel penggajian_potongan
            foreach ($potonganData as $pd) {
                PenggajianPotongan::create([
                    'penggajian_id' => $penggajian->id,
                    'potongan_id' => $pd['potongan_id'],
                    'jumlah' => $pd['jumlah']
                ]);
            }

            DB::commit();

            return redirect()->route('penggajian.index')
                ->with('success', 'Transaksi penggajian berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan slip gaji (detail penggajian).
     */
    public function show(Penggajian $penggajian)
    {
        $penggajian->load(['pegawai.jabatan', 'pegawai.departemen', 'tunjangan.tunjangan', 'potongan.potongan']);
        return view('penggajian.show', compact('penggajian'));
    }

    /**
     * Hapus data penggajian
     */
    public function destroy(Penggajian $penggajian)
    {
        $penggajian->delete();
        return redirect()->route('penggajian.index')
            ->with('success', 'Data penggajian berhasil dihapus.');
    }
}
