<?php

namespace App\Http\Controllers;

use App\Models\Potongan;
use App\Http\Requests\PotonganRequest;

class PotonganController extends Controller
{
    /**
     * Menampilkan daftar potongan.
     */
    public function index()
    {
        $potongan = Potongan::orderBy('id', 'desc')->get();
        return view('potongan.index', compact('potongan'));
    }

    /**
     * Menampilkan form tambah potongan.
     */
    public function create()
    {
        return view('potongan.create');
    }

    /**
     * Menyimpan potongan baru.
     */
    public function store(PotonganRequest $request)
    {
        Potongan::create($request->validated());

        return redirect()->route('potongan.index')
            ->with('success', 'Data potongan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit potongan.
     */
    public function edit(Potongan $potongan)
    {
        return view('potongan.edit', compact('potongan'));
    }

    /**
     * Mengupdate data potongan.
     */
    public function update(PotonganRequest $request, Potongan $potongan)
    {
        $potongan->update($request->validated());

        return redirect()->route('potongan.index')
            ->with('success', 'Data potongan berhasil diperbarui.');
    }

    /**
     * Menghapus potongan.
     */
    public function destroy(Potongan $potongan)
    {
        try {
            $potongan->delete();
            return redirect()->route('potongan.index')
                ->with('success', 'Data potongan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('potongan.index')
                ->with('error', 'Gagal menghapus data. Potongan sedang digunakan dalam transaksi penggajian.');
        }
    }
}
