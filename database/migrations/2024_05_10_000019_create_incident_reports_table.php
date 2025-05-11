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
        Schema::create('incident_reports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->uuid('reported_by_id');
            $table->datetime('incident_date');
            $table->string('location');
            $table->string('severity')->default('medium'); // low, medium, high, critical
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->text('follow_up_required')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->foreignId('resolved_by_id')->nullable();
            $table->datetime('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('client_id')
                  ->references('id')
                  ->on('clients')
                  ->onDelete('cascade');
                  
            $table->foreign('reported_by_id')
                  ->references('id')
                  ->on('peer_mentors')
                  ->onDelete('cascade');
                  
            $table->foreign('resolved_by_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
