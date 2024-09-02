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
                'aws_refresh_token' => 'Atzr|IwEBIMQb6u_-QBOnjcIq0jvh-qtKvUnSXctPvA6tlzILbHAtlt6qy4IhPJoWdDLqoWuAX2WNuIXU_NodQVDF2i8gD2fSMCh3PG0QHDNVlD-jS8zExVFBMwn9o59-hne2lnyrtAC_GyJLmSrqWKoch3iAsVsWPH51kroU-a2LJql_2dEYmPwc9ZHZKaH9Bj1BIN_CMiT2nohGE8EM6_hbrOXYAtYyQ-Yky1SPByrrDYXrTot0SS3I8iL0Un5ShGbU2qI4bEj0qGdDs8pM4ft6yj0yWoaYAL7d3SMIkgaGN7HDw36hv2mdtVlUm6nF-LbRLl61UwQ',
                'aws_client_id' => 'amzn1.application-oa2-client.639190666b4e40ca9e224e4dee45a3c8',
                'aws_client_secret' => 'amzn1.oa2-cs.v1.e8f69e4802c2b86c1ba82a759562e86b241596c2941c876ad90206b5881bff28',
                'aws_access_key' => 'AKIA4YHJMWPLB527EMWF',
                'aws_access_secret_key' => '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',
                'aws_access_role_arn' => 'arn:aws:iam::876662797270:role/Autice_newrole',
                'is_permitted' => true,
            ]
        );
    }
}
