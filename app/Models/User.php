<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table="users";
    
    protected $fillable = [
        'name',
        'email',
        'password',        
        'role',       
        'phone_number',
        'product_register_percent',
        'product_min_price',
        'product_max_price',
        'shipping_fee_include',
        'ng_keyword',
        'is_tracking',
        'is_permitted',
        'yahoo_token_one',
        'yahoo_token_two',
        'yahoo_token_three',
        'rakuten_app_id',
        'is_registering',
        'current_registering_file_name',
        'current_file_register_count',
        'current_registering_product_count',
        'reset_token',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
