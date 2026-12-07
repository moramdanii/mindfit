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
        Schema::table('mbti_types', function (Blueprint $table) {
            // Rename 'title' to 'name' if it exists
            if (Schema::hasColumn('mbti_types', 'title')) {
                $table->renameColumn('title', 'name');
            }

            // Rename 'image' to 'img' if it exists
            if (Schema::hasColumn('mbti_types', 'image')) {
                $table->renameColumn('image', 'img');
            }

            // Add new columns if they don't exist
            if (!Schema::hasColumn('mbti_types', 'tagline')) {
                $table->string('tagline')->nullable()->after('name');
            }
            if (!Schema::hasColumn('mbti_types', 'strengths')) {
                $table->text('strengths')->nullable()->after('description');
            }
            if (!Schema::hasColumn('mbti_types', 'weaknesses')) {
                $table->text('weaknesses')->nullable()->after('strengths');
            }
            if (!Schema::hasColumn('mbti_types', 'recommended_careers')) {
                $table->text('recommended_careers')->nullable()->after('weaknesses');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mbti_types', function (Blueprint $table) {
            $table->dropColumn(['tagline', 'strengths', 'weaknesses', 'recommended_careers']);

            if (Schema::hasColumn('mbti_types', 'name')) {
                $table->renameColumn('name', 'title');
            }
            if (Schema::hasColumn('mbti_types', 'img')) {
                $table->renameColumn('img', 'image');
            }
        });
    }
};
