<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->nullable();
            $table->string('phone_number')->nullable();
            $table->decimal('product_register_percent', 5, 2)->nullable();
            $table->decimal('product_min_price', 8, 2)->nullable();
            $table->decimal('product_max_price', 8, 2)->nullable();
            $table->boolean('shipping_fee_include')->default(false);
            $table->string('ng_keyword')->nullable();
            $table->boolean('is_tracking')->default(false);
            $table->boolean('is_permitted')->default(false);
            $table->string('yahoo_token_one')->nullable();
            $table->string('yahoo_token_two')->nullable();
            $table->string('yahoo_token_three')->nullable();
            $table->string('rakuten_app_id')->nullable();
            $table->string('is_registering')->default('stop');
            $table->string('current_registering_file_name')->nullable();
            $table->integer('current_file_register_count')->nullable();
            $table->integer('current_registering_product_count')->nullable();
            $table->string('reset_token')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
