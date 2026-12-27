<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'remember_me' => ['nullable' ,'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Введіть ім’я або email.',
            'login.string' => 'Некоректний формат логіна.',
            'login.max' => 'Логін не повинен перевищувати 255 символів.',

            'password.required' => 'Введіть пароль.',
            'password.string' => 'Пароль повинен бути рядком.',

            'remember.boolean' => 'Некоректне значення поля запам’ятовування.',
        ];
    }

    public function attributes(): array
    {
        return [
            'login' => 'логін або email',
            'password' => 'пароль',
        ];
    }
}
