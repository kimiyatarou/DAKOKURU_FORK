<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetTimestampsRequest extends FormRequest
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
        return [
            'period' => 'required|date_format:Y-m',
            'name_keywords' => 'nullable|string|max:120',
            'department_id' => 'nullable|string|max:10', // Assuming it's a string from form, can be integer
            'group_id' => 'nullable|string|max:10',      // Assuming it's a string from form, can be integer
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'period' => '対象月',
            'name_keywords' => '氏名キーワード',
            'department_id' => '部署',
            'group_id' => 'グループ',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'period.date_format' => ':attributeは「2024-10」のようにハイフン区切りの年月で指定してください。',
        ];
    }
}
