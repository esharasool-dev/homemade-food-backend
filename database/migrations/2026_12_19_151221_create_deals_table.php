<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ! Create deals table
    public function up(): void
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->text('description')->nullable();

            // ! Deal type: combo or promo
            $table->string('deal_type');

            // ! Combo offer details
            $table->integer('combo_price')->nullable();

            // ! Promo code details
            $table->string('promo_code')->nullable()->unique();
            $table->string('discount_type')->nullable();
            $table->integer('discount_value')->nullable();
            $table->integer('min_order_amount')->nullable();

            // ! Deal validity
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    // ! Remove deals table
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
