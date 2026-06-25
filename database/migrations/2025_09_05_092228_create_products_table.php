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
            $table->string('ar_name');
            $table->string('en_name');
            $table->text('ar_description')->nullable();
            $table->text('en_description')->nullable();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sub_category_id')
                ->nullable()
                ->constrained()->cascadeOnDelete();
            $table->foreignId('extra_sub_category_id')
                ->nullable()
                ->constrained()->cascadeOnDelete();
            $table->foreignId('extra_extra_sub_category_id')
                ->nullable()
                ->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('currency_id')->constrained('currencies')->cascadeOnDelete();
            $table->decimal('price',15,2)->default(0);
            $table->enum('return_exchange_type',['return_only','exchange_only','return_exchange','none'])->default('return_exchange');
            $table->string('ar_return_exchange_policy')->nullable();
            $table->string('en_return_exchange_policy')->nullable();
            $table->boolean('eligible_for_pre_order')->default(false);
            $table->boolean('is_product_for_kids')->default(false);
            $table->string('delivery_estimation_in_days')->nullable();
            $table->enum('stock_status', ['in_stock', 'out_stock'])->default('in_stock');
            $table->integer('available_quantity')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->bigInteger('views')->default(0);
            $table->timestamps();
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
