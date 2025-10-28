<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Отображение списка товаров
     */
    public function index()
    {
        // Массив товаров для Практики 1
        $products = [
            [
                'id' => 1,
                'name' => 'Ноутбук ASUS',
                'description' => 'Мощный игровой ноутбук с процессором Intel Core i7',
                'price' => 89990,
                'amount' => 5
            ],
            [
                'id' => 2,
                'name' => 'Смартфон Samsung Galaxy',
                'description' => 'Современный смартфон с отличной камерой',
                'price' => 45990,
                'amount' => 12
            ],
            [
                'id' => 3,
                'name' => 'Наушники Sony WH-1000XM4',
                'description' => 'Беспроводные наушники с шумоподавлением',
                'price' => 25990,
                'amount' => 8
            ],
            [
                'id' => 4,
                'name' => 'Клавиатура механическая',
                'description' => 'RGB подсветка, механические переключатели',
                'price' => 7990,
                'amount' => 15
            ],
            [
                'id' => 5,
                'name' => 'Монитор LG 27"',
                'description' => '4K разрешение, IPS матрица, 144Hz',
                'price' => 32990,
                'amount' => 3
            ]
        ];

        return view('products.index', compact('products'));
    }
}

