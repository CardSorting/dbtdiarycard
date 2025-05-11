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
        Schema::create('behavioral_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->uuid('created_by_id');
            $table->datetime('observation_date');
            $table->string('location')->nullable();
            $table->text('behavior_observed');
            $table->text('context')->nullable();
            $table->text('intervention')->nullable();
            $table->text('outcome')->nullable();
            $table->boolean('requires_follow_up')->default(false);
            $table->text('follow_up_notes')->nullable();
            $table->timestamps();

            $table->foreign('client_id')
                  ->references('id')
                  ->on('clients')
                  ->onDelete('cascade');
                  
            $table->foreign('created_by_id')
                  ->references('id')
                  ->on('peer_mentors')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('behavioral_notes');
    }
};
