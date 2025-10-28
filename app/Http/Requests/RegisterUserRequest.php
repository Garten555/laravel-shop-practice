<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    /**
     * Определяет, авторизован ли пользователь для этого запроса
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Разрешаем всем пользователям делать запрос на регистрацию
        return true;
    }

    /**
     * Правила валидации для запроса
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[а-яА-ЯёЁa-zA-Z\s\-]+$/u' // Только буквы, пробелы и дефисы
            ],
            'last_name' => [
                'required',
                'string',
                'max:50',
                'regex:/^[а-яА-ЯёЁa-zA-Z\s\-]+$/u' // Только буквы, пробелы и дефисы
            ],
            'login' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'unique:users,login',
                'regex:/^[a-zA-Z0-9_\-]+$/' // Только латиница, цифры, _, -
            ],
            'email' => [
                'required',
                'email:rfc,dns',
                'unique:users,email',
                'max:255'
            ],
            'phone' => [
                'required',
                'regex:/^\+7\d{3}-\d{3}-\d{2}-\d{2}$/' // Формат: +7XXX-XXX-XX-XX
            ],
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed' // Требует поле password_confirmation
            ],
        ];
    }

    /**
     * Кастомные сообщения об ошибках валидации на русском
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Имя
            'first_name.required' => 'Имя обязательно для заполнения',
            'first_name.regex' => 'Имя должно содержать только буквы (без цифр и спецсимволов)',
            'first_name.max' => 'Имя не должно превышать 50 символов',
            
            // Фамилия
            'last_name.required' => 'Фамилия обязательна для заполнения',
            'last_name.regex' => 'Фамилия должна содержать только буквы (без цифр и спецсимволов)',
            'last_name.max' => 'Фамилия не должна превышать 50 символов',
            
            // Логин
            'login.required' => 'Логин обязателен для заполнения',
            'login.min' => 'Логин должен содержать минимум 3 символа',
            'login.max' => 'Логин не должен превышать 50 символов',
            'login.unique' => 'Этот логин уже занят',
            'login.regex' => 'Логин может содержать только латинские буквы, цифры, _ и -',
            
            // Email
            'email.required' => 'Email обязателен для заполнения',
            'email.email' => 'Введите корректный email адрес (например: user@example.com)',
            'email.unique' => 'Пользователь с таким email уже зарегистрирован',
            'email.max' => 'Email не должен превышать 255 символов',
            
            // Телефон
            'phone.required' => 'Номер телефона обязателен для заполнения',
            'phone.regex' => 'Телефон должен быть в формате +7XXX-XXX-XX-XX',
            
            // Пароль
            'password.required' => 'Пароль обязателен для заполнения',
            'password.min' => 'Пароль должен содержать минимум 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ];
    }

    /**
     * Модификация данных после успешной валидации
     * Объединяем имя и фамилию в одно поле name
     *
     * @return void
     */
    protected function passedValidation(): void
    {
        // Объединяем имя и фамилию в поле name
        $this->merge([
            'name' => $this->first_name . ' ' . $this->last_name,
        ]);
    }
}

