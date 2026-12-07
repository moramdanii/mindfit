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
        Schema::create('period_health_tips', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul tips
            $table->enum('category', [
                'umum', // Tips umum
                'sebelum_periode', // Tips sebelum haid
                'saat_periode', // Tips saat haid
                'setelah_periode', // Tips setelah haid
                'telat_periode', // Tips kalau telat/tidak teratur
                'nyeri_haid', // Tips untuk mengurangi nyeri
                'makanan', // Rekomendasi makanan
                'olahraga', // Rekomendasi olahraga
            ])->default('umum');
            $table->text('description'); // Isi tips/saran
            $table->boolean('is_active')->default(true); // Aktif/tidak
            $table->integer('order')->default(0); // Urutan tampilan
            $table->timestamps();
            
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('period_health_tips');
    }
};
