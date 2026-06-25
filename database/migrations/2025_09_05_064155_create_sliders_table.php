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
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->string('ar_title')->nullable();
            $table->string('en_title')->nullable();
            $table->string('ar_subtitle')->nullable();
            $table->string('en_subtitle')->nullable();
            $table->string('ar_button_text')->nullable();
            $table->string('en_button_text')->nullable();
            $table->enum('action_type',['product','vendor','category','external_link','internal_link','none'])->default('none');
            $table->string('action_parameter')->nullable();
            $table->enum('media_type',['image','video'])->default('image');
            $table->string('media_path')->nullable();
            $table->string('cover_image')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('slider_type',['highlight-section','slider-section'])->default('slider-section');
            $table->integer('ordering')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
