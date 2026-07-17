<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Atrybuty, które można masowo przypisywać.
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image_path',
        'stock',
    ];
}