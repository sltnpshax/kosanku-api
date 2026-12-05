<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kamarId = $this->route('kamar')?->id ?? $this->route('kamar');

        return [
            'nomor_kamar' => 'required|string|max:10|unique:kamars,nomor_kamar,' . $kamarId,
            'tipe' => 'required|in:reguler,vip,eksklusif',
            'harga_bulanan' => 'required|integer|min:100000',
            'status' => 'required|in:tersedia,terisi,perbaikan',
            'fasilitas' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_kamar.required' => 'Nomor kamar wajib diisi.',
            'nomor_kamar.unique' => 'Nomor kamar sudah dipakai kamar lain.',
            'tipe.in' => 'Tipe kamar harus reguler, vip, atau eksklusif.',
            'harga_bulanan.min' => 'Harga bulanan minimal Rp 100.000.',
            'status.required' => 'Status kamar wajib diisi saat update penuh.',
        ];
    }
}
