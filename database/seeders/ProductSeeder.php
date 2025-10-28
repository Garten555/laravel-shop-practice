<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Заполнение таблицы products тестовыми данными
     *
     * @return void
     */
    public function run()
    {
        // Очищаем таблицу перед заполнением
        Product::truncate();

        // Массив тестовых товаров
        $products = [
            [
                'name' => 'Ноутбук ASUS ROG Strix',
                'description' => 'Мощный игровой ноутбук с процессором Intel Core i7, видеокартой RTX 3060, 16GB RAM',
                'price' => 89990,
                'amount' => 5
            ],
            [
                'name' => 'Смартфон Samsung Galaxy S23',
                'description' => 'Современный смартфон с отличной камерой 50MP, 8GB RAM, 256GB памяти',
                'price' => 45990,
                'amount' => 12
            ],
            [
                'name' => 'Наушники Sony WH-1000XM4',
                'description' => 'Беспроводные наушники с активным шумоподавлением, 30 часов работы',
                'price' => 25990,
                'amount' => 8
            ],
            [
                'name' => 'Клавиатура механическая HyperX',
                'description' => 'RGB подсветка, механические переключатели Cherry MX Red',
                'price' => 7990,
                'amount' => 15
            ],
            [
                'name' => 'Монитор LG 27" UltraGear',
                'description' => '4K разрешение, IPS матрица, 144Hz, HDR10',
                'price' => 32990,
                'amount' => 3
            ],
            [
                'name' => 'Мышь Logitech G Pro',
                'description' => 'Беспроводная игровая мышь, сенсор HERO 25K, 80 часов работы',
                'price' => 8990,
                'amount' => 20
            ],
            [
                'name' => 'SSD накопитель Samsung 970 EVO',
                'description' => 'NVMe M.2 SSD, 1TB, скорость чтения до 3500 MB/s',
                'price' => 9990,
                'amount' => 10
            ],
            [
                'name' => 'Веб-камера Logitech C920',
                'description' => 'Full HD 1080p, автофокус, стерео микрофоны',
                'price' => 6990,
                'amount' => 0  // Нет в наличии
            ],
            [
                'name' => 'Микрофон Blue Yeti',
                'description' => 'USB микрофон для стриминга, 4 режима записи',
                'price' => 12990,
                'amount' => null  // Количество не указано
            ],
            [
                'name' => 'Планшет iPad Air',
                'description' => 'M1 чип, 10.9" Liquid Retina дисплей, 64GB',
                'price' => 54990,
                'amount' => 7
            ],
        ];

        // Создаем записи в базе данных
        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Добавлено ' . count($products) . ' товаров в базу данных!');
    }
}
