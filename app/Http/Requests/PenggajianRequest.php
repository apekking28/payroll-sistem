<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenggajianRequest extends FormRequest
{
    /**
     * Tentukan apakah user berhak membuat request ini.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk transaksi penggajian.
     */
    public function rules(): array
    {
        return [
            'pegawai_id'    => 'required|exists:pegawai,id',
            'periode_bulan' => 'required|integer|between:1,12',
            'periode_tahun' => 'required|integer|min:2000|max:2099',
            'jumlah_hadir'  => 'required|integer|min:0',
            'jumlah_alpa'   => 'required|integer|min:0',
            'jumlah_lembur' => 'required|integer|min:0',
            'tunjangan_ids' => 'nullable|array',
            'tunjangan_ids.*' => 'exists:tunjangan,id',
            'potongan_ids'  => 'nullable|array',
            'potongan_ids.*' => 'exists:potongan,id',
            'keterangan'    => 'nullable|string|max:500',
        ];
    }

    /**
     * Pesan error dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'pegawai_id.required'    => 'Pegawai wajib dipilih.',
            'pegawai_id.exists'      => 'Pegawai yang dipilih tidak valid.',
            'periode_bulan.required' => 'Periode bulan wajib dipilih.',
            'periode_bulan.between'  => 'Periode bulan harus antara 1 sampai 12.',
            'periode_tahun.required' => 'Periode tahun wajib diisi.',
            'periode_tahun.integer'  => 'Periode tahun harus berupa angka.',
            'tunjangan_ids.*.exists' => 'Salah satu tunjangan yang dipilih tidak valid.',
            'potongan_ids.*.exists'  => 'Salah satu potongan yang dipilih tidak valid.',
        ];
    }
}
