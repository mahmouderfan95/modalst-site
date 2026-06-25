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
        Schema::create('extra_extra_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('extra_sub_category_id')->constrained()->cascadeOnDelete();
            $table->string('en_name');
            $table->string('ar_name');
            $table->string('image')->default('/storage/uploads/placeholder/default_image.jpg');
            $table->integer('ordering')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('extra_extra_sub_categories', function (Blueprint $table) {
            Schema::dropIfExists('extra_extra_sub_categories');
        });
    }
};
