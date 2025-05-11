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
        Schema::create('action_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('daily_entry_id');
            $table->foreign('daily_entry_id')->references('id')->on('daily_entries')->onDelete('cascade');
            $table->enum('action_type', ['self_harm', 'suicide_attempt', 'lying', 'avoid']);
            $table->boolean('occurred')->default(false);
            $table->integer('count')->default(0);
            $table->string('notes')->nullable();
            $table->timestamps();
            
            // Unique constraint to prevent duplicate action records
            $table->unique(['daily_entry_id', 'action_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_records');
    }
};
