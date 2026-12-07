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
        Schema::create('body_fat_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('weight', 5, 2); // Berat badan dalam kg
            $table->decimal('height', 5, 2); // Tinggi badan dalam cm
            $table->integer('age');
            $table->decimal('bmi', 5, 2); // Body Mass Index
            $table->decimal('body_fat_percentage', 5, 2);
            $table->string('category');
            $table->text('exercise_recommendation');
            $table->integer('tokens_used')->default(1);
            $table->timestamps();

            // Index untuk performa query
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('body_fat_tests');
    }
};
