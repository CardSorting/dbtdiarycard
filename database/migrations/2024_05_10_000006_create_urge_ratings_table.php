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
        Schema::create('urge_ratings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('daily_entry_id');
            $table->foreign('daily_entry_id')->references('id')->on('daily_entries')->onDelete('cascade');
            $table->enum('urge_type', ['self_harm', 'suicide', 'use']);
            $table->integer('rating')->default(0); // 0-5 scale
            $table->timestamps();
            
            // Unique constraint to prevent duplicate urge ratings
            $table->unique(['daily_entry_id', 'urge_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('urge_ratings');
    }
};
