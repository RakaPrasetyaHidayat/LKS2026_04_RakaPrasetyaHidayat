<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateCaptionRequest extends FormRequest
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
            'price'        => 'nullable|numeric|min:0',
            'description'  => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'Nama produk wajib diisi',
            'category.required'     => 'Kategori wajib diisi',
            'price.numeric'         => 'Harga harus berupa angka',
        ];
    }
}
