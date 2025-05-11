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
        Schema::create('daily_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('diary_card_id');
            $table->foreign('diary_card_id')->references('id')->on('diary_cards')->onDelete('cascade');
            $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            $table->float('sleep_hours')->nullable();
            $table->boolean('skills_used')->default(false);
            $table->timestamps();
            
            // Unique constraint to prevent duplicate entries for the same day
            $table->unique(['diary_card_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_entries');
    }
};
