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
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->bigInteger('quantity');
            $table->decimal('user_currency_price',15,2)->default(0);
            $table->decimal('vendor_currency_price',15,2)->default(0);
            $table->decimal('user_currency_discount_price')->nullable();
            $table->decimal('vendor_currency_discount_price')->nullable();
            $table->longText('product_json')->nullable();
            $table->longText('product_attribue_options_json')->nullable();
            $table->longText('product_discount_json')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
