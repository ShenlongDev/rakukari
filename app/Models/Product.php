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
        'rakuten_img_url',
        'product_name',
        'code_kind',
        'asin',
        'jan',
        'register_price',
        'target_price',
        'min_price',
        'shipping_fee',
        'shop_list',
        'status',
        'is_mailed',
        'update_time',
    ];
}
