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
        Schema::create('skill_use_ratings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('diary_card_id');
            $table->foreign('diary_card_id')->references('id')->on('diary_cards')->onDelete('cascade');
            $table->enum('skill_category', [
                'core_mindfulness', 'interpersonal_effectiveness', 'emotion_regulation', 
                'distress_tolerance', 'middle_path', 'addictions'
            ]);
            $table->string('skill_name');
            $table->integer('rating')->default(0); // 0-7 scale
            $table->timestamps();
            
            // Unique constraint to prevent duplicate skill ratings
            $table->unique(['diary_card_id', 'skill_category', 'skill_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_use_ratings');
    }
};
