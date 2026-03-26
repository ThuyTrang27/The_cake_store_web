<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RuleNhapab extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'a' => 'required|numeric',
            'b' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'a.required' => 'Trường a không được để trống',
            'a.numeric' => 'Trường a phải là số',
            'b.required' => 'Trường b không được để trống',
            'b.numeric' => 'Trường b phải là số',
        ];
    }
}
