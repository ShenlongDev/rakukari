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
            'name' => 'Genki Nakamura',
            'email' => 'topstar991122@gmail.com',
            'password' => Hash::make("123"),
            'role' => 'admin',
            'yahoo_token_one' => 'dj00aiZpPWVsMHpxandsWkxSayZzPWNvbnN1bWVyc2VjcmV0Jng9OTE-',
            'yahoo_token_two' => 'dj00aiZpPXp1Q3JOMGYyVXZ3TCZzPWNvbnN1bWVyc2VjcmV0Jng9NDM-',
            'yahoo_token_three' => 'dj00aiZpPUFGYjdaU1VKWXVCUyZzPWNvbnN1bWVyc2VjcmV0Jng9ODQ-',
            'rakuten_app_id' => '1014749376056201361',
            'is_permitted' => true,
            'product_min_price' => 2000,
            'product_max_price' => 10000, 
        ]);


        $stringArray = [
            "dj00aiZpPVBMQVE0N1dhT3JjQiZzPWNvbnN1bWVyc2VjcmV0Jng9MDY-",
            "dj00aiZpPUlEcVd5OGpUR0g1ViZzPWNvbnN1bWVyc2VjcmV0Jng9YmQ-",
            "dj00aiZpPTNWUWlRVGF6M2ZUWCZzPWNvbnN1bWVyc2VjcmV0Jng9MTA-",
            "dj00aiZpPU1ORWhEZGNzV0ltTiZzPWNvbnN1bWVyc2VjcmV0Jng9YWM-",
            "dj00aiZpPWlIenZrRGRvbnpLdCZzPWNvbnN1bWVyc2VjcmV0Jng9ZWQ-",
            "dj00aiZpPWxRc0lSQjhLSnVRUCZzPWNvbnN1bWVyc2VjcmV0Jng9MzQ-",
            "dj00aiZpPWhjdnpzN0hFSFFSTyZzPWNvbnN1bWVyc2VjcmV0Jng9MmY-",
            "dj00aiZpPWhRaGZyaWFWQVFYZSZzPWNvbnN1bWVyc2VjcmV0Jng9ZWI-",
            "dj00aiZpPWdUNHdwemFKMklJNyZzPWNvbnN1bWVyc2VjcmV0Jng9MDU-",
            "dj00aiZpPWZYcHM2SFFuQWlMQSZzPWNvbnN1bWVyc2VjcmV0Jng9MzI-",
            "dj00aiZpPTJqVjIybExEOEdsYiZzPWNvbnN1bWVyc2VjcmV0Jng9Y2M-",
            "dj00aiZpPTFQYkFUZzBXdFo1TiZzPWNvbnN1bWVyc2VjcmV0Jng9MGQ-",
            "dj00aiZpPTZpNzRESzdLRkJSMCZzPWNvbnN1bWVyc2VjcmV0Jng9MWU-",
            "dj00aiZpPVpBY0ZNcWFJSGx3TiZzPWNvbnN1bWVyc2VjcmV0Jng9OGI-",
            "dj00aiZpPW5UYnZGcTRrN2V5YyZzPWNvbnN1bWVyc2VjcmV0Jng9Yjg-",
            "dj00aiZpPTIwRlhKWGYzRzhKNiZzPWNvbnN1bWVyc2VjcmV0Jng9NDk-",
            "dj00aiZpPTA3emR3TkJ3THlmciZzPWNvbnN1bWVyc2VjcmV0Jng9MzY-",
            "dj00aiZpPTN0M0szdU13MUFnViZzPWNvbnN1bWVyc2VjcmV0Jng9NWM-",
            "dj00aiZpPUFCRzd4MjlNZVljMyZzPWNvbnN1bWVyc2VjcmV0Jng9Yjk-",
            "dj00aiZpPTg3cXhPRVRwQUh4RiZzPWNvbnN1bWVyc2VjcmV0Jng9NWE-",
            "dj00aiZpPU1FMlp0eGFIQ3pmNSZzPWNvbnN1bWVyc2VjcmV0Jng9NGU-",
            "dj00aiZpPUVNbTFYaHNkVVBoVyZzPWNvbnN1bWVyc2VjcmV0Jng9Njg-",
            "dj00aiZpPXdTUlFKUjBBcW9aTiZzPWNvbnN1bWVyc2VjcmV0Jng9NmU-",
            "dj00aiZpPVJPWU5GcUlIVGxVQSZzPWNvbnN1bWVyc2VjcmV0Jng9NGE-",
            "dj00aiZpPWM2cnRmWVF4NE52ViZzPWNvbnN1bWVyc2VjcmV0Jng9ZWU-",
            "dj00aiZpPXZqNUJsWkR2S1c5dSZzPWNvbnN1bWVyc2VjcmV0Jng9N2Y-",
            "dj00aiZpPWV5VmFNbERkRjFJZiZzPWNvbnN1bWVyc2VjcmV0Jng9ODY-"
        ];
        

        for ($i=0; $i < 9; $i++) { 
            # code...
            DB::table('users')->insert([
                'name' => 'Test User',
                'email' => 'test'.$i .'@gmail.com',
                'password' => Hash::make("123"),
                'role' => 'user',
                'yahoo_token_one' => $stringArray[$i*3],
                'yahoo_token_two' => $stringArray[$i*3 + 1],
                'yahoo_token_three' => $stringArray[$i*3 + 2],
                'rakuten_app_id' => '',
                'is_permitted' => true,
                'product_min_price' => 2000,
                'product_max_price' => 10000,                
            ]);
        }
    }
}
