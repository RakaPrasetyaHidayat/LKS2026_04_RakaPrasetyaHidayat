<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AISearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'query' => 'required|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'query.required' => 'Query pencarian wajib diisi',
            'query.string'   => 'Query harus berupa teks',
            'query.max'      => 'Query maksimal 500 karakter',
        ];
    }
}
