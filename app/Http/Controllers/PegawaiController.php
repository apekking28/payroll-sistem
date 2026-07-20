<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\Departemen;
use App\Http\Requests\PegawaiRequest;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Menampilkan daftar pegawai.
     */
    public function index()
    {
        // Eager load relasi jabatan dan departemen untuk efisiensi query
        $pegawai = Pegawai::with(['jabatan', 'departemen'])->orderBy('id', 'desc')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    /**
     * Menampilkan form tambah pegawai.
     */
    public function create()
    {
        $jabatan = Jabatan::all();
        $departemen = Departemen::all();
        return view('pegawai.create', compact('jabatan', 'departemen'));
    }

    /**
     * Menyimpan pegawai baru.
     */
    public function store(PegawaiRequest $request)
    {
        Pegawai::create($request->validated());

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pegawai.
     */
    public function show(Pegawai $pegawai)
    {
        $pegawai->load(['jabatan', 'departemen']);
        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Menampilkan form edit pegawai.
     */
    public function edit(Pegawai $pegawai)
    {
        $jabatan = Jabatan::all();
        $departemen = Departemen::all();
        return view('pegawai.edit', compact('pegawai', 'jabatan', 'departemen'));
    }

    /**
     * Mengupdate data pegawai.
     */
    public function update(PegawaiRequest $request, Pegawai $pegawai)
    {
        $pegawai->update($request->validated());

        return redirect()->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Menghapus pegawai.
     */
    public function destroy(Pegawai $pegawai)
    {
        try {
            $pegawai->delete();
            return redirect()->route('pegawai.index')
                ->with('success', 'Data pegawai berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('pegawai.index')
                ->with('error', 'Gagal menghapus data. Pegawai mungkin memiliki data penggajian terkait.');
        }
    }
}
