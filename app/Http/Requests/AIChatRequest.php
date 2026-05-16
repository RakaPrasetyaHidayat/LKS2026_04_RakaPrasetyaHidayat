<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AIChatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => 'required|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'message.required' => 'Pesan wajib diisi',
            'message.string'   => 'Pesan harus berupa teks',
            'message.max'      => 'Pesan maksimal 1000 karakter',
        ];
    }
}
