<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // ambil id dari route (support id / coupon)
        $id = $this->route('id') ?? $this->route('coupon');

        return [
            'coupon_name' => ['required', 'string', 'max:255'],

            'code' => [
                'required',
                'string',
                'max:100',
                Rule::unique('coupons', 'code')->ignore($id),
            ],

            'coupon_type' => ['required', 'in:1,2'],
            'shipping' => ['required', 'boolean'],

            'value' => ['required', 'numeric', 'min:0'],

            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
        ];
    }

    public function messages(): array
    {
        return [
            'coupon_name.required' => 'Nama kupon wajib diisi.',
            'coupon_name.max' => 'Nama kupon maksimal 255 karakter.',

            'code.required' => 'Kode kupon wajib diisi.',
            'code.max' => 'Kode kupon maksimal 100 karakter.',
            'code.unique' => 'Kode kupon sudah digunakan.',

            'coupon_type.required' => 'Tipe kupon wajib dipilih.',
            'coupon_type.in' => 'Tipe kupon tidak valid.',

            'shipping.required' => 'Status free shipping wajib dipilih.',
            'shipping.boolean' => 'Format free shipping tidak valid.',

            'value.required' => 'Nilai kupon wajib diisi.',
            'value.numeric' => 'Nilai kupon harus berupa angka.',
            'value.min' => 'Nilai kupon minimal 0.',

            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',

            'end_date.required' => 'Tanggal akhir wajib diisi.',
            'end_date.date' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal mulai.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation error',
            'errors' => $validator->errors()
        ], 422));
    }
}