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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('continent_id')->constrained('continents')->cascadeOnDelete();
            $table->string('en_name');
            $table->string('ar_name');
            $table->string('flag_image')->default('/uploads/placeholder/flag_avatar.png');
            $table->string('native_name');
            $table->string('iso_code')->nullable();
            $table->integer('ordering');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('countries', function (Blueprint $table) {
            Schema::dropIfExists('countries');
        });
    }
};
