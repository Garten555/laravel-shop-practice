<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Заполнение базы данных тестовыми данными
     *
     * @return void
     */
    public function run()
    {
        // Запускаем сидер для товаров
        $this->call([
            ProductSeeder::class,
        ]);

        $this->command->info('База данных успешно заполнена тестовыми данными!');
    }
}
