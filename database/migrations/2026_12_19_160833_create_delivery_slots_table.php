<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // ! Create delivery slots table
    public function up(): void
    {
        Schema::create('delivery_slots', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->time('start_time');
            $table->time('end_time');
            $table->time('cutoff_time');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    // ! Remove delivery slots table
    public function down(): void
    {
        Schema::dropIfExists('delivery_slots');
    }
};
