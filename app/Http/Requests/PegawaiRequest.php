<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PegawaiRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk data pegawai.
     * NIP harus unik, kecuali saat edit (abaikan record pegawai saat ini).
     */
    public function rules(): array
    {
        // Ambil ID pegawai jika sedang edit (dari route parameter)
        $pegawaiId = $this->route('pegawai') ? $this->route('pegawai')->id : null;

        return [
            'nip'           => 'required|string|max:20|unique:pegawai,nip,' . $pegawaiId,
            'nama_pegawai'  => 'required|string|max:100',
            'jabatan_id'    => 'required|exists:jabatan,id',
            'departemen_id' => 'required|exists:departemen,id',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_masuk' => 'required|date',
            'status'        => 'required|in:aktif,nonaktif',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nip.required'           => 'NIP wajib diisi.',
            'nip.unique'             => 'NIP sudah digunakan oleh pegawai lain.',
            'nip.max'                => 'NIP maksimal 20 karakter.',
            'nama_pegawai.required'  => 'Nama pegawai wajib diisi.',
            'jabatan_id.required'    => 'Jabatan wajib dipilih.',
            'jabatan_id.exists'      => 'Jabatan yang dipilih tidak valid.',
            'departemen_id.required' => 'Departemen wajib dipilih.',
            'departemen_id.exists'   => 'Departemen yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in'       => 'Jenis kelamin harus L atau P.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
            'tanggal_masuk.date'     => 'Format tanggal masuk tidak valid.',
            'status.required'        => 'Status wajib dipilih.',
            'status.in'              => 'Status harus aktif atau nonaktif.',
        ];
    }
}
