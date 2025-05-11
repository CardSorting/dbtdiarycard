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
        Schema::create('supervisor_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('supervisor_id')->constrained('peer_supervisors')->onDelete('cascade');
            $table->foreignUuid('recipient_id')->nullable()->constrained('peer_mentors')->onDelete('cascade');
            $table->text('content');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->timestamp('read_at')->nullable();
            $table->boolean('requires_acknowledgment')->default(false);
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();
            
            // Index to efficiently query notes for specific recipients or all broadcast notes
            $table->index(['supervisor_id', 'recipient_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supervisor_notes');
    }
};
