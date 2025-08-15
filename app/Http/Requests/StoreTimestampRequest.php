<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTimestampRequest extends FormRequest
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
            'type' => 'required|integer',
            'work_place' => 'required|integer|exists:work_places,id',
        ];
    }

    public function messages()
    {
        return [
            'work_place.exists' => '存在しない勤務場所を指定しています。',
        ];
    }
}
