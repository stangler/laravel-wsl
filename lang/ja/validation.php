<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | バリデーションで使われる既定のエラーメッセージ。
    | ":attribute" には attributes 配列（または項目名）が入る。
    |
    */

    'accepted' => ':attributeを承認してください。',
    'accepted_if' => ':otherが:valueの場合、:attributeを承認してください。',
    'active_url' => ':attributeが有効なURLではありません。',
    'after' => ':attributeには、:dateより後の日付を指定してください。',
    'after_or_equal' => ':attributeには、:date以降の日付を指定してください。',
    'alpha' => ':attributeはアルファベットのみがご利用できます。',
    'alpha_dash' => ':attributeは英数字とダッシュ(-)及び下線(_)がご利用できます。',
    'alpha_num' => ':attributeは英数字のみがご利用できます。',
    'any_of' => ':attributeが無効です。',
    'array' => ':attributeは配列でなくてはなりません。',
    'array_keys' => ':attributeのキーは:valuesのみがご利用できます。',
    'ascii' => ':attributeは半角英数字と記号のみがご利用できます。',
    'base64' => ':attributeはBase64文字列でなくてはなりません。',
    'before' => ':attributeには、:dateより前の日付を指定してください。',
    'before_or_equal' => ':attributeには、:date以前の日付を指定してください。',
    'between' => [
        'array' => ':attributeは:min〜:max個でなくてはなりません。',
        'file' => ':attributeは:min〜:maxキロバイトでなくてはなりません。',
        'numeric' => ':attributeは:min〜:maxの間でなくてはなりません。',
        'string' => ':attributeは:min〜:max文字でなくてはなりません。',
    ],
    'boolean' => ':attributeはtrueかfalseでなくてはなりません。',
    'can' => ':attributeには無効な値が含まれています。',
    'confirmed' => ':attributeの確認が一致しません。',
    'contains' => ':attributeに必要な値が含まれていません。',
    'current_password' => 'パスワードが違います。',
    'date' => ':attributeは有効な日付ではありません。',
    'date_equals' => ':attributeには、:dateと同じ日付を指定してください。',
    'date_format' => ':attributeは:format形式で指定してください。',
    'decimal' => ':attributeは小数点以下:decimal桁でなくてはなりません。',
    'declined' => ':attributeは拒否されなければなりません。',
    'declined_if' => ':otherが:valueの場合、:attributeは拒否されなければなりません。',
    'different' => ':attributeと:otherには異なる値を指定してください。',
    'digits' => ':attributeは:digits桁の数字でなくてはなりません。',
    'digits_between' => ':attributeは:min〜:max桁の数字でなくてはなりません。',
    'dimensions' => ':attributeの画像サイズが無効です。',
    'distinct' => ':attributeに重複した値があります。',
    'doesnt_contain' => ':attributeには:valuesを含めないでください。',
    'doesnt_end_with' => ':attributeは:valuesのいずれかで終わらないようにしてください。',
    'doesnt_start_with' => ':attributeは:valuesのいずれかで始まらないようにしてください。',
    'email' => ':attributeは有効なメールアドレスではありません。',
    'encoding' => ':attributeは:encodingでエンコードされている必要があります。',
    'ends_with' => ':attributeは:valuesのいずれかで終わる必要があります。',
    'enum' => '選択された:attributeは無効です。',
    'exists' => '選択された:attributeは無効です。',
    'extensions' => ':attributeは:valuesのいずれかの拡張子である必要があります。',
    'file' => ':attributeはファイルでなくてはなりません。',
    'filled' => ':attributeには値を指定してください。',
    'gt' => [
        'array' => ':attributeは:value個より多くなくてはなりません。',
        'file' => ':attributeは:valueキロバイトより大きくなくてはなりません。',
        'numeric' => ':attributeは:valueより大きくなければなりません。',
        'string' => ':attributeは:value文字より長くなければなりません。',
    ],
    'gte' => [
        'array' => ':attributeは:value個以上でなくてはなりません。',
        'file' => ':attributeは:valueキロバイト以上でなくてはなりません。',
        'numeric' => ':attributeは:value以上でなくてはなりません。',
        'string' => ':attributeは:value文字以上でなくてはなりません。',
    ],
    'hex_color' => ':attributeは有効な16進カラーコードではありません。',
    'image' => ':attributeは画像でなくてはなりません。',
    'in' => '選択された:attributeは無効です。',
    'in_array' => ':attributeは:otherに存在しません。',
    'in_array_keys' => ':attributeには:valuesのいずれかのキーを含めてください。',
    'integer' => ':attributeは整数でなくてはなりません。',
    'ip' => ':attributeは有効なIPアドレスではありません。',
    'ipv4' => ':attributeは有効なIPv4アドレスではありません。',
    'ipv6' => ':attributeは有効なIPv6アドレスではありません。',
    'json' => ':attributeは有効なJSON文字列ではありません。',
    'list' => ':attributeはリストでなくてはなりません。',
    'lowercase' => ':attributeは小文字でなくてはなりません。',
    'lt' => [
        'array' => ':attributeは:value個より少なくなくてはなりません。',
        'file' => ':attributeは:valueキロバイトより小さくなければなりません。',
        'numeric' => ':attributeは:valueより小さくなければなりません。',
        'string' => ':attributeは:value文字より短くなければなりません。',
    ],
    'lte' => [
        'array' => ':attributeは:value個以下でなくてはなりません。',
        'file' => ':attributeは:valueキロバイト以下でなくてはなりません。',
        'numeric' => ':attributeは:value以下でなくてはなりません。',
        'string' => ':attributeは:value文字以下でなくてはなりません。',
    ],
    'mac_address' => ':attributeは有効なMACアドレスではありません。',
    'max' => [
        'array' => ':attributeは:max個以下でなくてはなりません。',
        'file' => ':attributeは:maxキロバイト以下でなくてはなりません。',
        'numeric' => ':attributeは:max以下でなくてはなりません。',
        'string' => ':attributeは:max文字以下でなくてはなりません。',
    ],
    'max_digits' => ':attributeは:max桁以下でなくてはなりません。',
    'mimes' => ':attributeは:valuesタイプのファイルでなくてはなりません。',
    'mimetypes' => ':attributeは:valuesタイプのファイルでなくてはなりません。',
    'min' => [
        'array' => ':attributeは:min個以上でなくてはなりません。',
        'file' => ':attributeは:minキロバイト以上でなくてはなりません。',
        'numeric' => ':attributeは:min以上でなくてはなりません。',
        'string' => ':attributeは:min文字以上でなくてはなりません。',
    ],
    'min_digits' => ':attributeは:min桁以上でなくてはなりません。',
    'missing' => ':attributeは存在してはいけません。',
    'missing_if' => ':otherが:valueの場合、:attributeは存在してはいけません。',
    'missing_unless' => ':otherが:valueでない場合、:attributeは存在してはいけません。',
    'missing_with' => ':valuesが存在する場合、:attributeは存在してはいけません。',
    'missing_with_all' => ':valuesが存在する場合、:attributeは存在してはいけません。',
    'multiple_of' => ':attributeは:valueの倍数でなくてはなりません。',
    'not_in' => '選択された:attributeは無効です。',
    'not_regex' => ':attributeの形式が無効です。',
    'numeric' => ':attributeは数値でなくてはなりません。',
    'password' => [
        'letters' => ':attributeは少なくとも1文字の英字を含める必要があります。',
        'mixed' => ':attributeは少なくとも1文字の大文字と小文字を含める必要があります。',
        'numbers' => ':attributeは少なくとも1文字の数字を含める必要があります。',
        'symbols' => ':attributeは少なくとも1文字の記号を含める必要があります。',
        'uncompromised' => '指定された:attributeは情報漏洩に含まれています。別の:attributeを指定してください。',
    ],
    'present' => ':attributeが存在している必要があります。',
    'present_if' => ':otherが:valueの場合、:attributeが存在している必要があります。',
    'present_unless' => ':otherが:valueでない場合、:attributeが存在している必要があります。',
    'present_with' => ':valuesが存在する場合、:attributeが存在している必要があります。',
    'present_with_all' => ':valuesが存在する場合、:attributeが存在している必要があります。',
    'prohibited' => ':attributeは禁止されています。',
    'prohibited_if' => ':otherが:valueの場合、:attributeは禁止されています。',
    'prohibited_if_accepted' => ':otherが承認された場合、:attributeは禁止されています。',
    'prohibited_if_declined' => ':otherが拒否された場合、:attributeは禁止されています。',
    'prohibited_unless' => ':otherが:valuesでない場合、:attributeは禁止されています。',
    'prohibits' => ':attributeが存在する場合、:otherは存在してはいけません。',
    'regex' => ':attributeの形式が無効です。',
    'required' => ':attributeは必須です。',
    'required_array_keys' => ':attributeには:valuesのエントリーが必要です。',
    'required_if' => ':otherが:valueの場合、:attributeは必須です。',
    'required_if_accepted' => ':otherが承認された場合、:attributeは必須です。',
    'required_if_declined' => ':otherが拒否された場合、:attributeは必須です。',
    'required_unless' => ':otherが:valuesでない場合、:attributeは必須です。',
    'required_with' => ':valuesが存在する場合、:attributeは必須です。',
    'required_with_all' => ':valuesが存在する場合、:attributeは必須です。',
    'required_without' => ':valuesが存在しない場合、:attributeは必須です。',
    'required_without_all' => ':valuesが存在しない場合、:attributeは必須です。',
    'same' => ':attributeと:otherは一致していません。',
    'size' => [
        'array' => ':attributeは:size個でなくてはなりません。',
        'file' => ':attributeは:sizeキロバイトでなくてはなりません。',
        'numeric' => ':attributeは:sizeでなくてはなりません。',
        'string' => ':attributeは:size文字でなくてはなりません。',
    ],
    'starts_with' => ':attributeは:valuesのいずれかで始まる必要があります。',
    'string' => ':attributeは文字列でなくてはなりません。',
    'timezone' => ':attributeは有効なタイムゾーンではありません。',
    'unique' => ':attributeは既に存在します。',
    'uploaded' => ':attributeのアップロードに失敗しました。',
    'uppercase' => ':attributeは大文字でなくてはなりません。',
    'url' => ':attributeは有効なURLではありません。',
    'ulid' => ':attributeは有効なULIDではありません。',
    'uuid' => ':attributeは有効なUUIDではありません。',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | :attribute に入れる項目名。ここで日本語にするとメッセージ中の
    | title / body が「タイトル」「本文」に置き換わる。
    |
    */

    'attributes' => [
        'title' => 'タイトル',
        'body' => '本文',
    ],

];
