<?php
// lang/ja/validation.php

    return [
        'required' => ':attributeを入力してください。',
        'string' => ':attributeは文字列で入力してください。',
        'email' => ':attributeは正しいメールアドレス形式で入力してください。',
        'date' => ':attributeは正しい日付で入力してください。',
        'unique' => 'この:attributeはすでに使われています。',
        'exists' => '選択された:attributeは正しくありません。',
        'enum' => '選択された:attributeは正しくありません。',
        'after_or_equal' => ':attributeは:date以降の日付を指定してください。',
        'max' => [
            'string' => ':attributeは:max文字以内で入力してください。',
            'numeric' => ':attributeは:max以下で入力してください.',
            'array' => ':attributeは:max個以内で指定してください。',
        ],
        'confirmed' => ':attributeが確認用の入力と一致しません。',
        'min' => [
            'string' => ':attributeは:min文字以上で入力してください。',
        ],

        
        'attributes' => [
            'employee_code' => '社員コード',
            'name' => '名前',
            'email' => 'メールアドレス',
            'status' => '在籍状況',
            'joined_at' => '入社日',
            'retired_at' => '退職日',
            'department_id' => '部署',
            'position_id' => '役職',
            'start_date' => '開始日',
            'end_date' => '終了日',
            'change_reason' => '理由',
            'employee_id' => '社員',
            'password' => 'パスワード',
        ],
    ];