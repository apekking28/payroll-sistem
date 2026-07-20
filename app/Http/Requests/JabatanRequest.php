<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JabatanRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak membuat request ini.
     */
    public function authorize(): bool
    {
        return true; // Sudah dilindungi oleh middleware auth di route
    }

    /**
     * Aturan validasi untuk data jabatan.
     */
    public function rules(): array
    {
        return [
            'nama_jabatan' => 'required|string|max:100',
            'gaji_pokok'   => 'required|numeric|min:0',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
            'nama_jabatan.max'      => 'Nama jabatan maksimal 100 karakter.',
            'gaji_pokok.required'   => 'Gaji pokok wajib diisi.',
            'gaji_pokok.numeric'    => 'Gaji pokok harus berupa angka.',
            'gaji_pokok.min'        => 'Gaji pokok tidak boleh negatif.',
        ];
    }
}
