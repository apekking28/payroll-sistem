<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartemenRequest;
use App\Models\Departemen;

class DepartemenController extends Controller
{
    /**
     * Menampilkan daftar departemen.
     */
    public function index()
    {
        $departemen = Departemen::orderBy('id', 'desc')->get();

        return view('departemen.index', compact('departemen'));
    }

    /**
     * Menampilkan form tambah departemen.
     */
    public function create()
    {
        return view('departemen.create');
    }

    /**
     * Menyimpan departemen baru.
     */
    public function store(DepartemenRequest $request)
    {
        Departemen::create($request->validated());

        return redirect()->route('departemen.index')
            ->with('success', 'Data departemen berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit departemen.
     */
    public function edit(Departemen $departemen) // Harus Departemen
    {
        return view('departemen.edit', compact('departemen'));
    }

    /**
     * Mengupdate data departemen.
     */
    public function update(DepartemenRequest $request, Departemen $departemen)
    {
        $departemen->update($request->validated());

        return redirect()->route('departemen.index')
            ->with('success', 'Data departemen berhasil diperbarui.');
    }

    /**
     * Menghapus departemen.
     */
    public function destroy(Departemen $departemen)
    {
        try {
            $departemen->delete();

            return redirect()->route('departemen.index')
                ->with('success', 'Data departemen berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('departemen.index')
                ->with('error', 'Gagal menghapus data. Departemen mungkin sedang digunakan oleh data pegawai.');
        }
    }
}
