<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PotonganRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk data potongan.
     */
    public function rules(): array
    {
        return [
            'nama_potongan' => 'required|string|max:100',
            'jumlah'        => 'required|numeric|min:0',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_potongan.required' => 'Nama potongan wajib diisi.',
            'nama_potongan.max'      => 'Nama potongan maksimal 100 karakter.',
            'jumlah.required'        => 'Jumlah potongan wajib diisi.',
            'jumlah.numeric'         => 'Jumlah potongan harus berupa angka.',
            'jumlah.min'             => 'Jumlah potongan tidak boleh negatif.',
        ];
    }
}
