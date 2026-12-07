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
        Schema::dropIfExists('mbti_answers');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('mbti_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained('mbti_questions')->onDelete('cascade');
            $table->integer('answer'); // 1-5
            $table->timestamps();
        });
    }
};
