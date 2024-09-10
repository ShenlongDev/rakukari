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
        DB::table('users')->updateOrInsert(
            [
                'email' => 'yahooraku@admin.com'
            ],        
            [
                'name' => 'Admin Admin',
                'email' => 'yahooraku@admin.com',
                'password' => Hash::make("123"),
                'role' => 'admin',
                'yahoo_token_one' => 'dj00aiZpPU9PanRDcGhqekJJOCZzPWNvbnN1bWVyc2VjcmV0Jng9ZTc-',
                'yahoo_token_two' => 'dj00aiZpPUVmSHZlc2FYT1QxbCZzPWNvbnN1bWVyc2VjcmV0Jng9NjY-',
                'yahoo_token_three' => 'dj00aiZpPW1rUnJsbjNzZ0tpVyZzPWNvbnN1bWVyc2VjcmV0Jng9MGI-',
                'rakuten_app_id_one' => '1014749376056201361',
                'rakuten_app_id_two' => '1011848372899530196',
                'rakuten_app_id_three' => '1079000610371135503',
                'is_permitted' => true,
            ]
        );
    }
}
