<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ! Create deal items table
    public function up(): void
    {
        Schema::create('deal_items', function (Blueprint $table) {
            $table->id();

            // ! Connect with deals table
            $table->foreignId('deal_id')
                  ->constrained('deals')
                  ->cascadeOnDelete();

            // ! Connect with dishes table
            $table->foreignId('dish_id')
                  ->constrained('dishes')
                  ->cascadeOnDelete();

            // ! Quantity of each dish in combo
            $table->integer('quantity')->default(1);

            $table->timestamps();
        });
    }

    // ! Remove deal items table
    public function down(): void
    {
        Schema::dropIfExists('deal_items');
    }
};
