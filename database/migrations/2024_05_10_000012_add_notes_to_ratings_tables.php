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
        // Add notes column to emotion_ratings table
        Schema::table('emotion_ratings', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('rating');
        });

        // Add notes column to urge_ratings table
        Schema::table('urge_ratings', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emotion_ratings', function (Blueprint $table) {
            $table->dropColumn('notes');
        });

        Schema::table('urge_ratings', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};
