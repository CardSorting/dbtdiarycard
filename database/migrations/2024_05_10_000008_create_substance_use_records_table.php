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
        Schema::create('substance_use_records', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('daily_entry_id');
            $table->foreign('daily_entry_id')->references('id')->on('daily_entries')->onDelete('cascade');
            $table->enum('substance_type', ['street_drugs', 'alcohol', 'prescriptions', 'over_the_counter']);
            $table->string('details')->nullable();
            $table->timestamps();
            
            // Unique constraint to prevent duplicate substance use records
            $table->unique(['daily_entry_id', 'substance_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('substance_use_records');
    }
};
