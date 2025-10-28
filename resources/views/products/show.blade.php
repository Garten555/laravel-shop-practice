@extends('layouts.app')

@section('title', $product->name . ' - MyShop')

@push('styles')
<style>
    .product-detail {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .product-header {
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
    }

    .product-header h2 {
        color: #667eea;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .product-id {
        color: #999;
        font-size: 0.9rem;
    }

    .product-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-block {
        background: #f8f9ff;
        padding: 1.5rem;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }

    .info-block h3 {
        color: #667eea;
        font-size: 0.9rem;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .info-block .value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
    }

    .description-block {
        background: #f5f5f5;
        padding: 1.5rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .description-block h3 {
        color: #333;
        margin-bottom: 1rem;
    }

    .description-block p {
        color: #666;
        line-height: 1.6;
    }

    .status-badge {
        display: inline-block;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 1rem;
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

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #f0f0f0;
    }

    .btn {
        padding: 0.75rem 2rem;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .btn-back {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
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

    .meta-info {
        color: #999;
        font-size: 0.875rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f0f0f0;
    }
</style>
@endpush

@section('content')
<div class="product-detail">
    <div class="product-header">
        <h2>{{ $product->name }}</h2>
        <div class="product-id">ID товара: #{{ $product->id }}</div>
    </div>

    {{-- Изображение товара --}}
    @if($product->image)
        <div style="text-align: center; margin-bottom: 2rem;">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                 style="max-width: 100%; max-height: 400px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        </div>
    @endif

    <div class="product-info">
        <div class="info-block">
            <h3>💰 Цена</h3>
            <div class="value">{{ number_format($product->price, 0, ',', ' ') }} ₽</div>
        </div>

        <div class="info-block">
            <h3>📦 Наличие</h3>
            <div class="value">
                @if($product->amount === 0)
                    <span class="status-badge out-of-stock">❌ Нет в наличии</span>
                @elseif($product->amount === null)
                    <span class="status-badge unknown">❓ Не указано</span>
                @elseif($product->amount < 5)
                    <span class="status-badge low-stock">⚠️ Мало ({{ $product->amount }} шт.)</span>
                @else
                    <span class="status-badge in-stock">✅ В наличии ({{ $product->amount }} шт.)</span>
                @endif
            </div>
        </div>
    </div>

    <div class="description-block">
        <h3>📝 Описание товара</h3>
        <p>{{ $product->description ?? 'Описание товара отсутствует.' }}</p>
    </div>

    <div class="meta-info">
        <div>Добавлено: {{ $product->created_at->format('d.m.Y в H:i') }}</div>
        @if($product->updated_at != $product->created_at)
            <div>Обновлено: {{ $product->updated_at->format('d.m.Y в H:i') }}</div>
        @endif
    </div>

    <div class="action-buttons">
        <a href="{{ route('products.index') }}" class="btn btn-back">⬅️ Назад к каталогу</a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-edit">✏️ Редактировать</a>
        
        <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-delete" onclick="return confirm('Вы уверены, что хотите удалить этот товар?')">
                🗑️ Удалить
            </button>
        </form>
    </div>
</div>
@endsection

