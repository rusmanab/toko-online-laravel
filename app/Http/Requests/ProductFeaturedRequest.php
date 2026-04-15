<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductFeaturedRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id'   => 'required|array',
            'product_id.*' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required'   => 'Produk wajib diisi',
            'product_id.array'      => 'Format produk tidak valid',
            'product_id.*.required' => 'ID produk tidak boleh kosong',
            'product_id.*.string'   => 'ID produk harus berupa string',
            'product_id.*.max'      => 'ID produk maksimal 255 karakter',
        ];
    }

    // 🔥 INI KUNCI BIAR JSON (AJAX)
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422));
    }
}