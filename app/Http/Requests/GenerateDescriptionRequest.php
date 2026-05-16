<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateDescriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'category'     => 'required|string|max:255',
            'keywords'     => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'Nama produk wajib diisi',
            'product_name.string'   => 'Nama produk harus berupa teks',
            'product_name.max'      => 'Nama produk maksimal 255 karakter',
            'category.required'     => 'Kategori wajib diisi',
            'category.string'       => 'Kategori harus berupa teks',
        ];
    }
}
