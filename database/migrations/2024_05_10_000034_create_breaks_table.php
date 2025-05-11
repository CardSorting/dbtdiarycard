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
        Schema::create('breaks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('time_entry_id');
            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->string('break_type');
            $table->boolean('is_paid')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('created_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Foreign key to time_entries
            $table->foreign('time_entry_id')
                  ->references('id')
                  ->on('time_entries')
                  ->onDelete('cascade');
            
            // Indexes for faster querying
            $table->index(['time_entry_id', 'start_time']);
            $table->index('break_type');
            $table->index('is_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('breaks');
    }
};
