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
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('date_of_birth')->nullable();
            $table->enum('interest_type',['men','women','both']);
            $table->enum('theme_mode',['light','dark','system'])->default('system');
            $table->enum('stores_mode',['local','global'])->default('global');
            $table->enum('notification_mode',['on','off'])->default('on');
            $table->enum('email_promotion_mode',['on','off'])->default('on');
            $table->enum('email_stock_favorite_mode',['on','off'])->default('on');
            $table->enum('email_newly_added_favorite_mode',['on','off'])->default('on');
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};
