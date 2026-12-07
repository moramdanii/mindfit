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
        Schema::table('body_fat_tests', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('user_id')->constrained('body_fat_categories')->onDelete('set null');
            $table->text('nutrition_recommendation')->nullable()->after('exercise_recommendation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('body_fat_tests', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'nutrition_recommendation']);
        });
    }
};
