<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ! Create dishes table
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->cascadeOnDelete();

            $table->string('name');
            $table->text('description');
            $table->text('ingredients');
            $table->integer('price');
            $table->string('image')->nullable();

            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_vegetarian')->default(false);

            $table->string('serves')->nullable();

            $table->timestamps();
        });
    }

    // ! Remove dishes table
    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
