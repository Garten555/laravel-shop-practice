<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Веб-маршруты
|--------------------------------------------------------------------------
|
| Здесь регистрируются все веб-маршруты приложения.
| Эти маршруты загружаются RouteServiceProvider в группе с middleware "web".
|
*/

Route::get('/', function () {
    return view('welcome');
});

// === Маршруты для CRUD товаров ===

// Просмотр всех товаров (каталог)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Форма создания нового товара
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');

// Сохранение нового товара
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// Детальная страница товара
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Форма редактирования товара
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');

// Обновление товара
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');

// Удаление товара
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
