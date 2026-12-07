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
        Schema::create('zodiacs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('symbol');
            $table->integer('start_month');
            $table->integer('start_day');
            $table->integer('end_month');
            $table->integer('end_day');
            $table->string('element');
            $table->text('description');
            $table->text('characteristics');
            $table->text('strengths');
            $table->text('weaknesses');
            $table->string('lucky_color')->nullable();
            $table->string('lucky_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zodiacs');
    }
};
