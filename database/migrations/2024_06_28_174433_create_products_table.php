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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('product_img_url')->nullable();
            $table->string('product_name');
            $table->string('asin')->nullable();
            $table->string('jan')->nullable();
            $table->decimal('register_price', 10, 2)->nullable();
            $table->decimal('target_price', 10, 2)->nullable();
            $table->decimal('yahoo_price', 10, 2)->nullable();
            $table->decimal('rakuten_price', 10, 2)->nullable();
            $table->decimal('product_price_with_shipping_fee', 10, 2)->nullable();
            $table->string('yahoo_shop_url')->nullable();
            $table->string('rakuten_shop_url')->nullable();
            $table->boolean('status')->default(false);
            $table->boolean('is_mailed')->default(false);
            $table->timestamps();

            // Define foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('product_name');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
