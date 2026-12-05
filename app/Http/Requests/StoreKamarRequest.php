<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nomor_kamar' => 'required|string|max:10|unique:kamars,nomor_kamar',
            'tipe' => 'required|in:reguler,vip,eksklusif',
            'harga_bulanan' => 'required|integer|min:100000',
            'status' => 'sometimes|in:tersedia,terisi,perbaikan',
            'fasilitas' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.unique' => 'Nomor kamar sudah terdaftar.',
            'tipe.in' => 'Tipe kamar harus reguler, vip, atau eksklusif.',
            'harga_bulanan.min' => 'Harga bulanan minimal Rp 100.000.',
            'status.in' => 'Status kamar harus tersedia, terisi, atau perbaikan.',
        ];
    }
}
