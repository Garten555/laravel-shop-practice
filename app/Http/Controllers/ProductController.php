<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Отображение списка товаров из базы данных
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Получаем все товары из базы данных
        // Сортируем по дате создания (новые сначала)
        $products = Product::orderBy('created_at', 'desc')->get();

        return view('products.index', compact('products'));
    }
}

