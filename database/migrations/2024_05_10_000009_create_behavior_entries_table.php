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
        Schema::create('behavior_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('diary_card_id');
            $table->foreign('diary_card_id')->references('id')->on('diary_cards')->onDelete('cascade');
            $table->enum('behavior_type', ['apparently_unimportant', 'quality_of_life_interfering']);
            $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            $table->string('description');
            $table->timestamps();
            
            // Unique constraint to prevent duplicate behavior entries
            $table->unique(['diary_card_id', 'behavior_type', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('behavior_entries');
    }
};
