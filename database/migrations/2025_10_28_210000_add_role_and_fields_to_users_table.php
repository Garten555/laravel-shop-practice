<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Добавление дополнительных полей в таблицу users
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Логин пользователя (уникальный)
            $table->string('login', 50)->unique()->after('id');
            
            // Номер телефона
            $table->string('phone', 20)->after('email');
            
            // Роль пользователя (user или admin)
            $table->enum('role', ['user', 'admin'])->default('user')->after('phone');
        });
    }

    /**
     * Откат миграции - удаление добавленных полей
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['login', 'phone', 'role']);
        });
    }
};

