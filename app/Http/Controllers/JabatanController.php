<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Http\Requests\JabatanRequest;

class JabatanController extends Controller
{
    /**
     * Menampilkan daftar jabatan.
     */
    public function index()
    {
        $jabatan = Jabatan::orderBy('id', 'desc')->get();
        return view('jabatan.index', compact('jabatan'));
    }

    /**
     * Menampilkan form tambah jabatan.
     */
    public function create()
    {
        return view('jabatan.create');
    }

    /**
     * Menyimpan jabatan baru.
     */
    public function store(JabatanRequest $request)
    {
        Jabatan::create($request->validated());

        return redirect()->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit jabatan.
     */
    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', compact('jabatan'));
    }

    /**
     * Mengupdate data jabatan.
     */
    public function update(JabatanRequest $request, Jabatan $jabatan)
    {
        $jabatan->update($request->validated());

        return redirect()->route('jabatan.index')
            ->with('success', 'Data jabatan berhasil diperbarui.');
    }

    /**
     * Menghapus jabatan.
     */
    public function destroy(Jabatan $jabatan)
    {
        try {
            $jabatan->delete();
            return redirect()->route('jabatan.index')
                ->with('success', 'Data jabatan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('jabatan.index')
                ->with('error', 'Gagal menghapus data. Jabatan mungkin sedang digunakan oleh data pegawai.');
        }
    }
}
