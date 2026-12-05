<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kamar_id' => 'required|exists:kamars,id|unique:penghunis,kamar_id',
            'nama_lengkap' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'nik' => 'required|string|size:16|unique:penghunis,nik',
            'tanggal_masuk' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'kamar_id.exists' => 'Kamar yang dipilih tidak ditemukan.',
            'kamar_id.unique' => 'Kamar tersebut sudah ditempati penghuni lain.',
            'nik.size' => 'NIK wajib terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
            'tanggal_masuk.date' => 'Format tanggal masuk tidak valid (gunakan YYYY-MM-DD).',
        ];
    }
}
