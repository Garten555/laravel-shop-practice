<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Запуск миграции - создание таблицы products
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->comment('Название товара');
            $table->text('description')->nullable()->comment('Описание товара');
            $table->integer('price')->comment('Цена товара');
            $table->integer('amount')->nullable()->comment('Количество на складе');
            $table->timestamps();
        });
    }

    /**
     * Откат миграции - удаление таблицы products
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
