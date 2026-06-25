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
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('currency_id')->constrained('currencies')->cascadeOnDelete();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();
            $table->foreignId('phone_code_id')->constrained('country_phone_codes')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email')->nullable()->unique();
            $table->integer('email_verified')->default(0);
            $table->string('profile_image')->default('/images/default_image.jpg');
            $table->string('password');
            $table->boolean('is_admin')->default(false);
            $table->string('mobile')->nullable();
            $table->integer('mobile_verified')->default(0);
            $table->string('main_language')->default('ar');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('time_zone')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
