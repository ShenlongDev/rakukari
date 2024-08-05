<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YahooProduct extends Model
{
    use HasFactory;

    protected $table="yahoo_products";
    
    protected $fillable = [
        'user_id',
        'yahoo_img_url',
        'product_name',
        'asin',
        'jan',
        'register_price',
        'target_price',
        'min_price',
        'shipping_fee',
        'shop_url',
        'status',
        'is_mailed',
    ];
}
