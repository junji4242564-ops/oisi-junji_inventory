<?php

return [
    'required' => ':attributeは必須です。',
    'string' => ':attributeは文字列で入力してください。',
    'integer' => ':attributeは整数で入力してください。',
    'numeric' => ':attributeは数値で入力してください。',
    'email' => ':attributeはメールアドレスの形式で入力してください。',
    'unique' => 'この:attributeはすでに登録されています。',
    'exists' => '選択された:attributeは存在しません。',
    'in' => '選択された:attributeは正しくありません。',
    'regex' => ':attributeの形式が正しくありません。',
    'confirmed' => ':attributeが確認用と一致しません。',
    'image' => ':attributeには画像ファイルを指定してください。',
    'mimes' => ':attributeには:values形式のファイルを指定してください。',
    'uploaded' => ':attributeのアップロードに失敗しました。',

    'max' => [
        'numeric' => ':attributeは:max以下で入力してください。',
        'string' => ':attributeは:max文字以内で入力してください。',
        'file' => ':attributeは:maxKB以下のファイルを指定してください。',
    ],
    'min' => [
        'numeric' => ':attributeは:min以上で入力してください。',
        'string' => ':attributeは:min文字以上で入力してください。',
    ],

        'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],
];
