@extends('layouts.app')

@section('title', 'Админ-панель - MyShop')

@push('styles')
<style>
    .admin-container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .admin-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .admin-header h2 {
        color: #667eea;
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .admin-header .badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        font-weight: 600;
    }

    .admin-info {
        background: #f8f9ff;
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .admin-info h3 {
        color: #333;
        margin-bottom: 1rem;
    }

    .admin-info p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 0.5rem;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 8px;
        text-align: center;
    }

    .stat-card h4 {
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        opacity: 0.9;
    }

    .stat-card .number {
        font-size: 2.5rem;
        font-weight: 700;
    }

    .admin-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .action-btn {
        padding: 1rem;
        background: white;
        border: 2px solid #667eea;
        color: #667eea;
        text-decoration: none;
        border-radius: 8px;
        text-align: center;
        font-weight: 600;
        transition: all 0.3s;
    }

    .action-btn:hover {
        background: #667eea;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
    }
</style>
@endpush

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h2>👑 Админ-панель</h2>
        <span class="badge">Администратор: {{ Auth::user()->name }}</span>
    </div>

    <div class="admin-info">
        <h3>🎉 Добро пожаловать в панель администратора!</h3>
        <p>У вас есть полный доступ к управлению магазином:</p>
        <p>✅ Добавление, редактирование и удаление товаров</p>
        <p>✅ Управление пользователями (в будущих версиях)</p>
        <p>✅ Просмотр статистики</p>
    </div>

    <div class="admin-stats">
        <div class="stat-card">
            <h4>Всего товаров</h4>
            <div class="number">{{ \App\Models\Product::count() }}</div>
        </div>
        <div class="stat-card">
            <h4>Пользователей</h4>
            <div class="number">{{ \App\Models\User::count() }}</div>
        </div>
        <div class="stat-card">
            <h4>Администраторов</h4>
            <div class="number">{{ \App\Models\User::where('role', 'admin')->count() }}</div>
        </div>
    </div>

    <h3 style="text-align: center; margin-bottom: 1rem; color: #333;">Быстрые действия</h3>
    
    <div class="admin-actions">
        <a href="{{ route('products.index') }}" class="action-btn">📦 Каталог товаров</a>
        <a href="{{ route('products.create') }}" class="action-btn">➕ Добавить товар</a>
        <a href="{{ route('products.index') }}" class="action-btn">👥 Пользователи</a>
        <a href="{{ route('logout') }}" class="action-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            🚪 Выход
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
@endsection

