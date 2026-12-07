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
        Schema::create('histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('feature_type'); // 'zodiac', 'bmi', 'haid', 'mbti', etc
            $table->string('title'); // e.g., "Cek Zodiac", "Cek BMI"
            $table->text('input_data')->nullable(); // JSON data input user
            $table->text('result_data')->nullable(); // JSON data hasil
            $table->integer('tokens_used')->default(1); // Jumlah token yang dipakai
            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'feature_type']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histories');
    }
};
