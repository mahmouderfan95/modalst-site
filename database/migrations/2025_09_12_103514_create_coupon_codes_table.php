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
        Schema::create('coupon_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('value_type',['fixed','percent'])->default('fixed');
            $table->decimal('value',10,2)->default(0);
            $table->foreignId('currency_id')->constrained('currencies')->cascadeOnDelete();
            $table->enum('added_by',['admin','vendor']);
            $table->foreignId('added_vendor_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('added_admin_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->enum('added_for',['all_products','specific_product','all_vendor_products']);
            $table->foreignId('for_product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->foreignId('for_vendor_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->bigInteger('usage_count')->default(0);
            $table->enum('status',['active','inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupon_codes');
    }
};
