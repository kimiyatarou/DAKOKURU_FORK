<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $userId = $this->route('user');

        return [
            'fn_jp' => 'required',
            'fn_jp_hira' => 'required',
            'fn_jp_kata' => 'required',
            'fn_en' => 'required',
            'ln_jp' => 'required',
            'ln_jp_hira' => 'required',
            'ln_jp_kata' => 'required',
            'ln_en' => 'required',
            'oln_jp' => 'nullable',
            'oln_jp_hira' => 'nullable',
            'oln_jp_kata' => 'nullable',
            'oln_en' => 'nullable',
            'mn_jp' => 'nullable',
            'mn_jp_hira' => 'nullable',
            'mn_jp_kata' => 'nullable',
            'mn_en' => 'nullable',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($userId)
            ],
            'password' => 'nullable|min:4|max:255',
            'employee_no' => [
                'required',
                Rule::unique('users')->ignore($userId)
            ],
            'joining_date' => 'required',
            'retirement_date' => 'nullable|date|after_or_equal:joining_date',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attributeを入力してください。',
            'email' => ':attributeの形式が正しくありません。',
            'max' => ':attributeは:max文字以内で入力してください。',
            'min' => ':attributeは:min文字以上で入力してください。',
            'unique' => 'この:attributeはすでに登録済みです。',
            'after_or_equal' => ':attributeは:dateより後の日付を指定してください。',
        ];
    }

    public function attributes()
    {
        return [
            'fn_jp' => '名前(正式表示)',
            'fn_jp_hira' => '名前(ひらがな)',
            'fn_jp_kata' => '名前(カタカナ)',
            'fn_en' => '名前(英語)',
            'ln_jp' => '姓(正式表示)',
            'ln_jp_hira' => '姓(ひらがな)',
            'ln_jp_kata' => '姓(カタカナ)',
            'ln_en' => '姓(英語)',
            'oln_jp' => '旧姓(正式表示)',
            'oln_jp_hira' => '旧姓(ひらがな)',
            'oln_jp_kata' => '旧姓(カタカナ)',
            'oln_en' => '旧姓(英語)',
            'mn_jp' => 'ミドルネーム(正式表示)',
            'mn_jp_hira' => 'ミドルネーム(ひらがな)',
            'mn_jp_kata' => 'ミドルネーム(カタカナ)',
            'mn_en' => 'ミドルネーム(英語)',
            'email' => 'メールアドレス',
            'password' => 'パスワード',
            'employee_no' => '社員番号',
            'joining_date' => '入社日',
            'retirement_date' => '退社日',
        ];
    }
}
