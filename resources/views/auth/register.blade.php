@extends('layouts.app')

@section('title', 'Регистрация - MyShop')

@push('styles')
<style>
    .auth-container {
        max-width: 500px;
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

    .form-hint {
        font-size: 0.85rem;
        color: #999;
        margin-top: 0.25rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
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
        margin-top: 1rem;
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
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-header">
        <h2>📝 Регистрация</h2>
        <p>Создайте аккаунт в MyShop</p>
    </div>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        {{-- Имя и Фамилия --}}
        <div class="form-row">
            <div class="form-group">
                <label for="first_name">Имя <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="first_name" 
                    name="first_name" 
                    value="{{ old('first_name') }}"
                    placeholder="Иван"
                    class="@error('first_name') error @enderror"
                    pattern="[а-яА-ЯёЁa-zA-Z\s\-]+"
                    title="Имя должно содержать только буквы"
                    minlength="2"
                    maxlength="50"
                    required
                >
                @error('first_name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="last_name">Фамилия <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="last_name" 
                    name="last_name" 
                    value="{{ old('last_name') }}"
                    placeholder="Иванов"
                    class="@error('last_name') error @enderror"
                    pattern="[а-яА-ЯёЁa-zA-Z\s\-]+"
                    title="Фамилия должна содержать только буквы"
                    minlength="2"
                    maxlength="50"
                    required
                >
                @error('last_name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Логин --}}
        <div class="form-group">
            <label for="login">Логин <span class="required">*</span></label>
            <input 
                type="text" 
                id="login" 
                name="login" 
                value="{{ old('login') }}"
                placeholder="ivan_ivanov"
                class="@error('login') error @enderror"
                pattern="[a-zA-Z0-9_\-]+"
                title="Только латинские буквы, цифры, _ и -"
                minlength="3"
                maxlength="50"
                required
            >
            <div class="form-hint">Минимум 3 символа (латиница, цифры, _ и -)</div>
            @error('login')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}"
                placeholder="ivan@example.com"
                class="@error('email') error @enderror"
                pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}"
                title="Введите корректный email (например: user@example.com)"
                required
            >
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        {{-- Телефон --}}
        <div class="form-group">
            <label for="phone">Номер телефона <span class="required">*</span></label>
            <input 
                type="tel" 
                id="phone" 
                name="phone" 
                value="{{ old('phone') }}"
                placeholder="+7999-123-45-67"
                class="@error('phone') error @enderror"
                pattern="\+7\d{3}-\d{3}-\d{2}-\d{2}"
                title="Формат: +7XXX-XXX-XX-XX (например: +7999-123-45-67)"
                maxlength="16"
                required
            >
            <div class="form-hint">Формат: +7XXX-XXX-XX-XX</div>
            @error('phone')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        {{-- Пароль --}}
        <div class="form-group">
            <label for="password">Пароль <span class="required">*</span></label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="Минимум 6 символов"
                class="@error('password') error @enderror"
                minlength="6"
                required
            >
            <div class="form-hint">Минимум 6 символов</div>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        {{-- Подтверждение пароля --}}
        <div class="form-group">
            <label for="password_confirmation">Подтвердите пароль <span class="required">*</span></label>
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                placeholder="Повторите пароль"
                minlength="6"
                required
            >
            <div class="form-hint" id="password-match-hint" style="display: none;"></div>
        </div>

        <button type="submit" class="btn-submit">✅ Зарегистрироваться</button>
    </form>

    <div class="auth-footer">
        <p>Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ========== МАСКА ДЛЯ ТЕЛЕФОНА ==========
    const phoneInput = document.getElementById('phone');
    
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, ''); // Удаляем все кроме цифр
        
        // Ограничиваем длину
        if (value.length > 11) {
            value = value.slice(0, 11);
        }
        
        // Форматируем
        let formatted = '';
        if (value.length > 0) {
            formatted = '+7';
            if (value.length > 1) {
                formatted += value.slice(1, 4);
            }
            if (value.length >= 5) {
                formatted += '-' + value.slice(4, 7);
            }
            if (value.length >= 8) {
                formatted += '-' + value.slice(7, 9);
            }
            if (value.length >= 10) {
                formatted += '-' + value.slice(9, 11);
            }
        }
        
        e.target.value = formatted;
    });
    
    // Автозаполнение +7 при фокусе
    phoneInput.addEventListener('focus', function(e) {
        if (e.target.value === '') {
            e.target.value = '+7';
        }
    });
    
    // Предотвращаем удаление +7
    phoneInput.addEventListener('keydown', function(e) {
        if (e.target.value === '+7' && (e.key === 'Backspace' || e.key === 'Delete')) {
            e.preventDefault();
        }
    });
    
    // ========== ПРОВЕРКА СОВПАДЕНИЯ ПАРОЛЕЙ ==========
    const password = document.getElementById('password');
    const passwordConfirmation = document.getElementById('password_confirmation');
    const passwordHint = document.getElementById('password-match-hint');
    
    function checkPasswordMatch() {
        if (passwordConfirmation.value.length > 0) {
            if (password.value === passwordConfirmation.value) {
                passwordHint.style.display = 'block';
                passwordHint.style.color = '#2e7d32';
                passwordHint.textContent = '✅ Пароли совпадают';
                passwordConfirmation.style.borderColor = '#4caf50';
            } else {
                passwordHint.style.display = 'block';
                passwordHint.style.color = '#c62828';
                passwordHint.textContent = '❌ Пароли не совпадают';
                passwordConfirmation.style.borderColor = '#f44336';
            }
        } else {
            passwordHint.style.display = 'none';
            passwordConfirmation.style.borderColor = '#e0e0e0';
        }
    }
    
    password.addEventListener('input', checkPasswordMatch);
    passwordConfirmation.addEventListener('input', checkPasswordMatch);
    
    // ========== ЗАПРЕТ ВВОДА ЦИФР В ИМЯ И ФАМИЛИЮ ==========
    const firstName = document.getElementById('first_name');
    const lastName = document.getElementById('last_name');
    
    function preventNumbers(e) {
        // Разрешаем: буквы, пробел, дефис, Backspace, Delete, стрелки
        const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
        if (allowedKeys.includes(e.key)) return;
        
        // Запрещаем цифры
        if (/\d/.test(e.key)) {
            e.preventDefault();
        }
    }
    
    firstName.addEventListener('keypress', preventNumbers);
    lastName.addEventListener('keypress', preventNumbers);
    
    // ========== ЗАПРЕТ РУССКИХ БУКВ В ЛОГИНЕ ==========
    const loginInput = document.getElementById('login');
    
    loginInput.addEventListener('keypress', function(e) {
        const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'];
        if (allowedKeys.includes(e.key)) return;
        
        // Разрешаем только: латиницу, цифры, _, -
        if (!/[a-zA-Z0-9_\-]/.test(e.key)) {
            e.preventDefault();
        }
    });
});
</script>
@endpush

@endsection

