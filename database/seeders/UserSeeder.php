<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin Admin',
            'email' => 'yahooraku@admin.com',
            'password' => Hash::make("123"),
            'role' => 'admin',
            'yahoo_token_one' => 'dj00aiZpPWVsMHpxandsWkxSayZzPWNvbnN1bWVyc2VjcmV0Jng9OTE-',
            'yahoo_token_two' => 'dj00aiZpPXp1Q3JOMGYyVXZ3TCZzPWNvbnN1bWVyc2VjcmV0Jng9NDM-',
            'yahoo_token_three' => 'dj00aiZpPUFGYjdaU1VKWXVCUyZzPWNvbnN1bWVyc2VjcmV0Jng9ODQ-',
            'rakuten_app_id' => '1014749376056201361',
            'is_permitted' => true,
        ]);
    }
}
