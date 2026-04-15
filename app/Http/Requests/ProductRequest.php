<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            //'sku' => 'string|max:100|unique:products,sku,' . $this->id,
            //'category_id' => 'required|integer',
            //'brand_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'imageProduct' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
            'status' => 'nullable|in:0,1',
        ];
    }

    // 🔥 CUSTOM ERROR MESSAGE (optional tapi bagus)
    public function messages(): array
    {
        return [
            'product_name.required' => 'Nama produk wajib diisi',
            //'sku.required' => 'SKU wajib diisi',
            //'sku.unique' => 'SKU sudah digunakan',
            'price.required' => 'Harga wajib diisi',
            'qty.required' => 'Qty wajib diisi',
            'image.imageProduct' => 'File harus berupa gambar',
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