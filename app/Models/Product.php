<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table="products";
    
    protected $fillable = [
        'user_id',
        'product_img_url',
        'product_name',
        'asin',
        'jan',
        'register_price',
        'target_price',
        'product_price_with_shipping_fee',
        'shop_url',
        'status',
        'is_mailed',
    ];
}
