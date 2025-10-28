@extends('layouts.app')

@section('title', 'Каталог товаров - MyShop')

@push('styles')
<style>
    .products-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .products-header h2 {
        color: #667eea;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .empty-state {
        background: white;
        border-radius: 10px;
        padding: 3rem;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: #667eea;
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #666;
        font-size: 1rem;
    }

    .products-table {
        width: 100%;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .products-table table {
        width: 100%;
        border-collapse: collapse;
    }

    .products-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .products-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .products-table td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .products-table tbody tr {
        transition: background-color 0.3s;
    }

    .products-table tbody tr:hover {
        background-color: #f8f9ff;
    }

    .products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .product-name {
        font-weight: 600;
        color: #333;
        font-size: 1.1rem;
    }

    .product-description {
        color: #666;
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    .price {
        color: #667eea;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .status-badge.in-stock {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-badge.low-stock {
        background: #fff3e0;
        color: #e65100;
    }

    .status-badge.out-of-stock {
        background: #ffebee;
        color: #c62828;
    }

    .status-badge.unknown {
        background: #f5f5f5;
        color: #616161;
    }

    /* Кнопка добавления товара */
    .add-product-btn {
        display: inline-block;
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: 600;
        margin-bottom: 2rem;
        transition: all 0.3s;
    }

    .add-product-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
    }

    /* Flash-сообщения */
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 5px;
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .alert-success {
        background: #e8f5e9;
        color: #2e7d32;
        border-left: 4px solid #4caf50;
    }

    .alert-error {
        background: #ffebee;
        color: #c62828;
        border-left: 4px solid #f44336;
    }

    /* Кнопки действий в таблице */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn-action {
        padding: 0.4rem 0.8rem;
        border: none;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }

    .btn-view {
        background: #2196f3;
        color: white;
    }

    .btn-view:hover {
        background: #1976d2;
    }

    .btn-edit {
        background: #4caf50;
        color: white;
    }

    .btn-edit:hover {
        background: #45a049;
    }

    .btn-delete {
        background: #f44336;
        color: white;
    }

    .btn-delete:hover {
        background: #da190b;
    }

    .product-name-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .product-name-link:hover {
        color: #764ba2;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')

{{-- Flash-сообщения --}}
@if(session('success'))
    <div class="alert alert-success">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        ❌ {{ session('error') }}
    </div>
@endif

<div class="products-header">
    <h2>Каталог товаров</h2>
    <p>Все доступные товары в нашем магазине</p>
    
    {{-- Кнопка добавления товара (только для админов) --}}
    @auth
        @if(Auth::user()->isAdmin())
            <div style="text-align: center; margin-top: 1.5rem;">
                <a href="{{ route('products.create') }}" class="add-product-btn">➕ Добавить товар</a>
            </div>
        @endif
    @endauth
</div>

{{-- Проверка: если товаров нет, показываем сообщение --}}
@if($products->isEmpty())
    <div class="empty-state">
        <div class="empty-state-icon">📦</div>
        <h3>Товары пока не добавлены</h3>
        <p>Каталог пуст. Скоро здесь появятся новые товары!</p>
    </div>
@else
    <div class="products-table">
        <table>
            <thead>
                <tr>
                    <th>Фото</th>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Статус</th>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <th>Действия</th>
                        @endif
                    @endauth
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                        @else
                            <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: #999;">
                                📦
                            </div>
                        @endif
                    </td>
                    <td>{{ $product->id }}</td>
                    <td>
                        {{-- Название товара - ссылка на детальную страницу --}}
                        <a href="{{ route('products.show', $product->id) }}" class="product-name-link">
                            {{ $product->name }}
                        </a>
                    </td>
                    <td>
                        <div class="product-description">
                            {{ Str::limit($product->description ?? 'Описание отсутствует', 100) }}
                        </div>
                    </td>
                    <td>
                        <span class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                    </td>
                    <td>
                        {{-- Условие: если количество 0 - товар не в наличии --}}
                        @if($product->amount === 0)
                            <span class="status-badge out-of-stock">❌ Нет</span>
                        @elseif($product->amount === null)
                            <span class="status-badge unknown">❓ Не указано</span>
                        @elseif($product->amount < 5)
                            <span class="status-badge low-stock">⚠️ Мало ({{ $product->amount }})</span>
                        @else
                            <span class="status-badge in-stock">✅ В наличии ({{ $product->amount }})</span>
                        @endif
                    </td>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <td>
                                {{-- Кнопки действий (только для админов) --}}
                                <div class="action-buttons">
                                    <a href="{{ route('products.show', $product->id) }}" class="btn-action btn-view">👁️</a>
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn-action btn-edit">✏️</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" onclick="return confirm('Удалить товар: {{ $product->name }}?')">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    @endauth
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection

