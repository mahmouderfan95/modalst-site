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
        Schema::create('vendor_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('legal_store_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('ar_store_description')->nullable();
            $table->string('en_store_description')->nullable();
            $table->enum('identification_method',['idnational_id','business_license'])->nullable();
            $table->string('identification_file')->nullable();
            $table->enum('store_type',['local','global'])->default('local');
            $table->enum('application_commission_type',['fixed','percentage'])->default('fixed');
            $table->decimal('application_commission_value',10,2)->default(0);
            $table->enum('show_store_followers',['on','off'])->default('on');
            $table->enum('show_store_sales_quantitiy',['on','off'])->default('on');
            $table->enum('show_store_stock_quantitiy',['on','off'])->default('on');
            $table->enum('show_store_rating_and_reviews',['on','off'])->default('on');
            $table->enum('status',['new','pending','pending_payment','approved'])->default('new');
            $table->enum('theme_mode',['light','dark'])->default('light');
            $table->enum('notification_mode',['on','off'])->default('on');
            $table->enum('dhl_insurance',['yes','no'])->default('no');
            $table->enum('show_call',['on','off'])->default('on');
            $table->integer('views')->default(0);
            $table->string('size_chart')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_details', function (Blueprint $table) {
            Schema::dropIfExists('vendor_details');
        });
    }
};
