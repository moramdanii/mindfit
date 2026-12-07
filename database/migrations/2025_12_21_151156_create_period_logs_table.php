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
        Schema::create('period_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('cycle_length')->nullable();
            $table->integer('period_length')->nullable(); 
            $table->text('symptoms')->nullable();
            $table->enum('flow_intensity', ['ringan', 'sedang', 'berat'])->nullable();
            $table->text('notes')->nullable();
            $table->integer('tokens_used')->default(1);
            $table->timestamps();

            // Index untuk performa
            $table->index('user_id');
            $table->index('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('period_logs');
    }
};
