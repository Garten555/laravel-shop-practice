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

// Маршрут для каталога товаров
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
