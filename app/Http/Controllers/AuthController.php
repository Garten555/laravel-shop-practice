<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Показать форму регистрации
     *
     * @return \Illuminate\View\View
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Обработка регистрации нового пользователя
     *
     * @param RegisterUserRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(RegisterUserRequest $request)
    {
        // Валидация уже выполнена в RegisterUserRequest
        // Данные уже модифицированы (name объединен из first_name и last_name)
        
        // Создаем нового пользователя
        $user = User::create([
            'name' => $request->name, // Уже объединенное имя и фамилия
            'login' => $request->login,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // Хэшируем пароль
            'role' => 'user', // По умолчанию обычный пользователь
        ]);

        // Автоматически авторизуем пользователя после регистрации
        Auth::login($user);

        // Перенаправляем на главную страницу каталога с сообщением
        return redirect()->route('products.index')
            ->with('success', 'Добро пожаловать, ' . $user->name . '! Регистрация прошла успешно.');
    }

    /**
     * Показать форму входа
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Обработка входа пользователя
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Валидация входных данных
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Введите логин',
            'password.required' => 'Введите пароль',
        ]);

        // Попытка авторизации
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Регенерация сессии для безопасности
            $request->session()->regenerate();

            // Перенаправление на предыдущую страницу или на каталог
            return redirect()->intended(route('products.index'))
                ->with('success', 'Добро пожаловать, ' . Auth::user()->name . '!');
        }

        // Если авторизация не удалась
        return back()->withErrors([
            'login' => 'Неверный логин или пароль.',
        ])->onlyInput('login');
    }

    /**
     * Выход пользователя из системы
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        $userName = Auth::user()->name;
        
        Auth::logout();

        // Инвалидация сессии
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')
            ->with('success', 'До свидания, ' . $userName . '! Вы вышли из системы.');
    }
}

