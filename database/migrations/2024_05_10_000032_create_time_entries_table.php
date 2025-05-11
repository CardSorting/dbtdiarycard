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
        Schema::create('time_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->uuid('organization_id');
            $table->foreign('organization_id')
                  ->references('id')
                  ->on('organizations')
                  ->onDelete('cascade');
            $table->foreignId('created_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->dateTime('clock_in');
            $table->dateTime('clock_out')->nullable();
            $table->string('status');
            $table->text('notes')->nullable();
            $table->string('ip_address')->nullable();
            $table->json('geo_location')->nullable();
            $table->timestamps();
            
            // Add indexes for commonly queried columns
            $table->index(['user_id', 'clock_in']);
            $table->index(['organization_id', 'clock_in']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_entries');
    }
};
