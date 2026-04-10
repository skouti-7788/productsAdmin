<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name_product',
        'code_product',
        'price_product',
        'quantity_product',
        'category_product',
        'image_product',
        'file_product',
        'status_product',
    ];
}
