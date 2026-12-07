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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->enum('gender', ['M', 'F'])->nullable()->after('email');
            $table->date('birthdate')->nullable()->after('gender');
            $table->integer('free_tokens')->default(3)->after('birthdate');
            $table->boolean('email_verified')->default(false)->after('email_verified_at');
            $table->string('verification_token')->nullable()->after('email_verified');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'gender', 'birthdate', 'free_tokens', 'email_verified', 'verification_token']);
        });
    }
};
