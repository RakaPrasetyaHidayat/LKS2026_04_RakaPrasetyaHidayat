<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AIRecommendCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'Nama produk wajib diisi',
            'product_name.string'   => 'Nama produk harus berupa teks',
        ];
    }
}
