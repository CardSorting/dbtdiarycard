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
        Schema::create('diary_cards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->date('week_start_date');
            $table->enum('filled_out_frequency', ['daily', '2-3_times', 'once'])->nullable();
            $table->boolean('filled_out_in_session')->default(false);
            $table->timestamps();
            
            // Unique constraint to prevent duplicate diary cards for the same week
            $table->unique(['client_id', 'week_start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diary_cards');
    }
};
