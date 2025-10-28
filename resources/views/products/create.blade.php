@extends('layouts.app')

@section('title', 'Добавить товар - MyShop')

@push('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .form-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .form-header h2 {
        color: #667eea;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e0e0e0;
        border-radius: 5px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-group input[type="file"] {
        padding: 0.5rem;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
    }

    .form-hint {
        font-size: 0.85rem;
        color: #999;
        margin-top: 0.25rem;
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .error-message {
        color: #c62828;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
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

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #f5f5f5;
        color: #666;
    }

    .btn-secondary:hover {
        background: #e0e0e0;
    }

    .required {
        color: #c62828;
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <div class="form-header">
        <h2>➕ Добавить новый товар</h2>
        <p>Заполните форму для добавления товара в каталог</p>
    </div>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Название товара <span class="required">*</span></label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name') }}"
                placeholder="Например: Ноутбук ASUS"
                required
            >
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Описание товара</label>
            <textarea 
                id="description" 
                name="description"
                placeholder="Подробное описание товара, его характеристики..."
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="price">Цена (₽) <span class="required">*</span></label>
            <input 
                type="number" 
                id="price" 
                name="price" 
                value="{{ old('price') }}"
                placeholder="9990"
                min="0"
                required
            >
            @error('price')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="amount">Количество на складе (шт)</label>
            <input 
                type="number" 
                id="amount" 
                name="amount" 
                value="{{ old('amount') }}"
                placeholder="10"
                min="0"
            >
            @error('amount')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Изображение товара</label>
            <input 
                type="file" 
                id="image" 
                name="image" 
                accept="image/*"
            >
            <div class="form-hint">Форматы: JPEG, JPG, PNG, GIF, WEBP (макс. 2MB)</div>
            @error('image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">✅ Сохранить товар</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">❌ Отмена</a>
        </div>
    </form>
</div>
@endsection

