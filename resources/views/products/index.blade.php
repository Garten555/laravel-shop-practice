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
</style>
@endpush

@section('content')
<div class="products-header">
    <h2>Каталог товаров</h2>
    <p>Все доступные товары в нашем магазине</p>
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
                    <th>ID</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        <div class="product-name">{{ $product->name }}</div>
                    </td>
                    <td>
                        <div class="product-description">{{ $product->description ?? 'Описание отсутствует' }}</div>
                    </td>
                    <td>
                        <span class="price">{{ number_format($product->price, 0, ',', ' ') }} ₽</span>
                    </td>
                    <td>
                        {{-- Условие: если количество 0 - товар не в наличии --}}
                        @if($product->amount === 0)
                            <span class="status-badge out-of-stock">❌ Товар не в наличии</span>
                        @elseif($product->amount === null)
                            <span class="status-badge unknown">❓ Количество не указано</span>
                        @elseif($product->amount < 5)
                            <span class="status-badge low-stock">⚠️ Мало ({{ $product->amount }} шт.)</span>
                        @else
                            <span class="status-badge in-stock">✅ В наличии ({{ $product->amount }} шт.)</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection

