<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TunjanganRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk data tunjangan.
     */
    public function rules(): array
    {
        return [
            'nama_tunjangan' => 'required|string|max:100',
            'jumlah'         => 'required|numeric|min:0',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_tunjangan.required' => 'Nama tunjangan wajib diisi.',
            'nama_tunjangan.max'      => 'Nama tunjangan maksimal 100 karakter.',
            'jumlah.required'         => 'Jumlah tunjangan wajib diisi.',
            'jumlah.numeric'          => 'Jumlah tunjangan harus berupa angka.',
            'jumlah.min'              => 'Jumlah tunjangan tidak boleh negatif.',
        ];
    }
}
