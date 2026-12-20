<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ! Create reviews table
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // ! Review may belong to a dish
            $table->foreignId('dish_id')
                  ->nullable()
                  ->constrained('dishes')
                  ->nullOnDelete();

            $table->string('customer_name');
            $table->unsignedTinyInteger('rating');
            $table->text('comment');

            // ! Review date
            $table->date('created_at');

        });
    }

    // ! Remove reviews table
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
