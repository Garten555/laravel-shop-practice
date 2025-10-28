<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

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

// === Маршруты для авторизации и регистрации ===

// Регистрация
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);

// Вход
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);

// Выход (только для авторизованных)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// === Админ-панель (только для администраторов) ===
Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('admin');

// === Маршруты для товаров ===

// Публичные маршруты (доступны всем)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Защищенные маршруты (только для админов)
Route::middleware(['admin'])->group(function () {
    // Форма создания нового товара
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    
    // Сохранение нового товара
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    
    // Форма редактирования товара
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    
    // Обновление товара
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    
    // Удаление товара
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
});
