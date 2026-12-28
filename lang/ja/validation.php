<?php

// このアプリで使うルールだけを定義する。ここにないルールは英語で表示される
return [
    'after' => ':attributeは:dateより後にしてください。',
    'after_or_equal' => ':attributeは:date以降にしてください。',
    'array' => ':attributeの形式が正しくありません。',
    'before' => ':attributeは:dateより前にしてください。',
    'before_or_equal' => ':attributeは:date以前にしてください。',
    'boolean' => ':attributeの値が正しくありません。',
    'date' => ':attributeは正しい日付にしてください。',
    'date_format' => ':attributeの形式が正しくありません。',
    'distinct' => ':attributeが重複しています。',
    'email' => ':attributeは正しいメールアドレスの形式で入力してください。',
    'enum' => '選んだ:attributeが正しくありません。',
    'exists' => '選んだ:attributeが見つかりません。',
    'in' => '選んだ:attributeが正しくありません。',
    'integer' => ':attributeの値が正しくありません。',
    'list' => ':attributeの形式が正しくありません。',
    'max' => [
        'array' => ':attributeは:max個以内で選んでください。',
        'numeric' => ':attributeは:max以下にしてください。',
        'string' => ':attributeは:max文字以内で入力してください。',
    ],
    'min' => [
        'array' => ':attributeは:min個以上選んでください。',
        'numeric' => ':attributeは:min以上にしてください。',
        'string' => ':attributeは:min文字以上で入力してください。',
    ],
    'regex' => ':attributeの形式が正しくありません。',
    'required' => ':attributeを入力してください。',
    'string' => ':attributeの形式が正しくありません。',
    'unique' => 'この:attributeはすでに登録されています。',

    'custom' => [],

    'attributes' => [
        'email' => 'メールアドレス',
        'password' => 'パスワード',
    ],
];
