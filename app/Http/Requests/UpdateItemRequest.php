<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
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
            'name' => '商品名',
            'category_id' => 'カテゴリ',
            'supplier_id' => '仕入先',
            'price' => '単価',
            'reorder_point' => '発注点',
            'description' => '説明',
            'image' => '商品画像',
        ];
    }
}
