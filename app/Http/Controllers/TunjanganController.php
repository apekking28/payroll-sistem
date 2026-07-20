<?php

namespace App\Http\Controllers;

use App\Models\Tunjangan;
use App\Http\Requests\TunjanganRequest;

class TunjanganController extends Controller
{
    /**
     * Menampilkan daftar tunjangan.
     */
    public function index()
    {
        $tunjangan = Tunjangan::orderBy('id', 'desc')->get();
        return view('tunjangan.index', compact('tunjangan'));
    }

    /**
     * Menampilkan form tambah tunjangan.
     */
    public function create()
    {
        return view('tunjangan.create');
    }

    /**
     * Menyimpan tunjangan baru.
     */
    public function store(TunjanganRequest $request)
    {
        Tunjangan::create($request->validated());

        return redirect()->route('tunjangan.index')
            ->with('success', 'Data tunjangan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit tunjangan.
     */
    public function edit(Tunjangan $tunjangan)
    {
        return view('tunjangan.edit', compact('tunjangan'));
    }

    /**
     * Mengupdate data tunjangan.
     */
    public function update(TunjanganRequest $request, Tunjangan $tunjangan)
    {
        $tunjangan->update($request->validated());

        return redirect()->route('tunjangan.index')
            ->with('success', 'Data tunjangan berhasil diperbarui.');
    }

    /**
     * Menghapus tunjangan.
     */
    public function destroy(Tunjangan $tunjangan)
    {
        try {
            $tunjangan->delete();
            return redirect()->route('tunjangan.index')
                ->with('success', 'Data tunjangan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('tunjangan.index')
                ->with('error', 'Gagal menghapus data. Tunjangan sedang digunakan dalam transaksi penggajian.');
        }
    }
}
