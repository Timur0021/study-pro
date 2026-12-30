<?php

namespace App\Http\Requests\Admin\Team\Roles;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')->ignore($this->route('role')),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Вкажіть назву ролі.',
            'name.string' => 'Назва ролі повинна бути текстом.',
            'name.max' => 'Назва ролі не може перевищувати 255 символів.',
            'name.unique' => 'Роль із такою назвою вже існує.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'назва ролі',
        ];
    }
}
