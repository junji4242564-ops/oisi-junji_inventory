<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_code' => ['required', 'string', 'max:20', 'regex:/^ITM-\d{4}$/', 'unique:items,item_code'],
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'price' => ['required', 'integer', 'min:0', 'max:1000000'],
            'reorder_point' => ['required', 'integer', 'min:0', 'max:9999'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'item_code' => '商品コード',
            'name' => '商品名',
            'category_id' => 'カテゴリ',
            'supplier_id' => '仕入先',
            'price' => '単価',
            'reorder_point' => '発注点',
            'description' => '説明',
            'image' => '商品画像',
        ];
    }

    public function messages(): array
    {
        return [
            'item_code.regex' => '商品コードは「ITM-」＋数字4桁の形式で入力してください（例：ITM-0021）。',
        ];
    }
}
