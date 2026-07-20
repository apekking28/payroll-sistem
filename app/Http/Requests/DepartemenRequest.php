<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartemenRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk data departemen.
     */
    public function rules(): array
    {
        return [
            'nama_departemen' => 'required|string|max:100',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_departemen.required' => 'Nama departemen wajib diisi.',
            'nama_departemen.max'      => 'Nama departemen maksimal 100 karakter.',
        ];
    }
}
