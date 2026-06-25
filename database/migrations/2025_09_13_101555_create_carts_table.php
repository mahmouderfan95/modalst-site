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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('user_currency_id')
                ->default(1)
                ->constrained('currencies')->cascadeOnDelete();
            $table->foreignId('vendor_currency_id')
                ->default(1)
                ->constrained('currencies')->cascadeOnDelete();
            $table->foreignId('application_currency_id')
                ->default(1)
                ->constrained('currencies')->cascadeOnDelete();
            $table->enum('application_commission_type',['fixed','percentage'])->default('fixed');
            $table->decimal('application_commission_value',15,2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->decimal('coupon_code_value',15,2)->nullable();
            $table->foreignId('coupon_currency_id')->nullable()->constrained('currencies')->cascadeOnDelete();
            $table->enum('coupon_added_by',['admin','vendor'])->nullable();
            $table->foreignId('coupon_id')
                ->nullable()
                ->constrained('coupon_codes')->cascadeOnDelete();
            $table->longText('coupon_json')->nullable();
            $table->longText('currency_rates_json')->nullable();
            $table->enum('status',['pending','ordered','completed','canceled'])->default('pending');
            $table->decimal('total',15,2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
