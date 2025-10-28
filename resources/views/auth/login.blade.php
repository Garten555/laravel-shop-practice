@extends('layouts.app')

@section('title', 'Вход - MyShop')

@push('styles')
<style>
    .auth-container {
        max-width: 450px;
        margin: 2rem auto;
        background: white;
        border-radius: 10px;
        padding: 2.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .auth-header h2 {
        color: #667eea;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .auth-header p {
        color: #666;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }

    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-group input:focus {
        outline: none;
        border-color: #667eea;
    }

    .form-group input.error {
        border-color: #f44336;
    }

    .error-message {
        color: #c62828;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .required {
        color: #c62828;
    }

    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .remember-me input {
        width: auto;
        cursor: pointer;
    }

    .btn-submit {
        width: 100%;
        padding: 0.875rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
    }

    .auth-footer {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f0f0f0;
    }

    .auth-footer a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }

    .general-error {
        background: #ffebee;
        color: #c62828;
        padding: 1rem;
        border-radius: 5px;
        margin-bottom: 1.5rem;
        border-left: 4px solid #f44336;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-header">
        <h2>🔐 Вход</h2>
        <p>Войдите в свой аккаунт</p>
    </div>

    {{-- Общая ошибка авторизации --}}
    @if($errors->has('login'))
        <div class="general-error">
            ❌ {{ $errors->first('login') }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        {{-- Логин --}}
        <div class="form-group">
            <label for="login">Логин <span class="required">*</span></label>
            <input 
                type="text" 
                id="login" 
                name="login" 
                value="{{ old('login') }}"
                placeholder="Введите ваш логин"
                class="@error('login') error @enderror"
                required
                autofocus
            >
        </div>

        {{-- Пароль --}}
        <div class="form-group">
            <label for="password">Пароль <span class="required">*</span></label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Введите ваш пароль"
                class="@error('password') error @enderror"
                required
            >
        </div>

        {{-- Запомнить меня --}}
        <div class="form-options">
            <label class="remember-me">
                <input type="checkbox" name="remember" value="1">
                <span>Запомнить меня</span>
            </label>
        </div>

        <button type="submit" class="btn-submit">🚀 Войти</button>
    </form>

    <div class="auth-footer">
        <p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
    </div>
</div>
@endsection

