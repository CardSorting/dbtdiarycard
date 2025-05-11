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
        Schema::create('weekly_summaries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('diary_card_id');
            $table->foreign('diary_card_id')->references('id')->on('diary_cards')->onDelete('cascade');
            $table->text('achievements')->nullable();
            $table->text('discussion_topics')->nullable();
            $table->timestamps();
            
            // One-to-one relationship with diary_card
            $table->unique('diary_card_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_summaries');
    }
};
