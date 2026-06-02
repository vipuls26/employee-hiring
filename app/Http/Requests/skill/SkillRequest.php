<?php

namespace App\Http\Requests\skill;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SkillRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'skills' => ['required', 'array'],
            'skills.*' => ['exists:skills,id'],
        ];
    }


    public function messages()
    {
        return [
            'skills.required' => 'Please select at least one skill.',
            'skills.array' => 'The selected skills must be sent as a list.',
            'skills.*.exists' => 'One of the selected skills is invalid.',
        ];
    }
}
