<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $penghuniId = $this->route('penghuni')?->id ?? $this->route('penghuni');

        return [
            'kamar_id' => 'required|exists:kamars,id|unique:penghunis,kamar_id,' . $penghuniId,
            'nama_lengkap' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'nik' => 'required|string|size:16|unique:penghunis,nik,' . $penghuniId,
            'tanggal_masuk' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'kamar_id.exists' => 'Kamar tujuan tidak ditemukan.',
            'kamar_id.unique' => 'Kamar tujuan sudah ditempati penghuni lain.',
            'nik.size' => 'NIK wajib terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar pada penghuni lain.',
        ];
    }
}
