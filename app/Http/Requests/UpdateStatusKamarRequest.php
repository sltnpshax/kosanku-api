<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusKamarRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'required|in:tersedia,terisi,perbaikan',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'Status kamar wajib diisi',
            'status.in' => 'Status kamar harus berupa tersedia, terisi, dan perbaikan',
        ];
    }
}
