<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Таблица, связанная с моделью
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * Атрибуты, которые можно массово заполнять
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'amount',
        'image',
    ];

    /**
     * Атрибуты, которые должны быть приведены к определенному типу
     *
     * @var array
     */
    protected $casts = [
        'price' => 'integer',
        'amount' => 'integer',
    ];
}
