<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('day_number');
            $table->integer('target_cigarettes');
            $table->timestamps();

            $table->unique(['user_id', 'day_number']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
