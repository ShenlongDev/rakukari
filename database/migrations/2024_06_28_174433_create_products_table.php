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
            $table->string('rakuten_img_url')->nullable();
            $table->string('product_name');
            $table->string('code_kind')->nullable();
            $table->string('asin')->nullable();
            $table->string('jan')->nullable();
            $table->decimal('register_price', 10, 2)->nullable();
            $table->decimal('target_price', 10, 2)->nullable();
            $table->decimal('min_price', 10, 2)->nullable();
            $table->decimal('shipping_fee', 10, 2)->nullable();
            $table->json('shop_list')->nullable();
            $table->boolean('status')->default(false);
            $table->boolean('is_mailed')->default(false);
            $table->timestamp('update_time')->nullable();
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
