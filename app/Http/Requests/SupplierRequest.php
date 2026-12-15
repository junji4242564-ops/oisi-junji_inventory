<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9-]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => '仕入先名',
            'phone' => '電話番号',
            'email' => 'メールアドレス',
            'address' => '住所',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => '電話番号は数字とハイフンのみで入力してください。',
        ];
    }
}
