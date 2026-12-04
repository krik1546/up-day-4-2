<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'min:6', 'regex:/^[a-zA-Z0-9]+$/', 'unique:users,login'],
            'password' => ['required', 'string', 'min:8'],
            'fio' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Введите логин.',
            'login.min' => 'Логин должен содержать минимум 6 символов.',
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'login.unique' => 'Такой логин уже занят.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен содержать минимум 8 символов.',
            'fio.required' => 'Укажите ФИО.',
            'phone.required' => 'Укажите контактный номер телефона.',
            'email.required' => 'Укажите e-mail.',
            'email.email' => 'Некорректный формат e-mail.',
            'email.unique' => 'Этот e-mail уже зарегистрирован.',
        ];
    }
}
