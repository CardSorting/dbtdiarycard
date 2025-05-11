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
        Schema::create('risk_alerts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('risk_assessment_id')->constrained('risk_assessments')->onDelete('cascade');
            $table->string('trigger_source');
            $table->json('trigger_details')->nullable();
            $table->foreignUuid('acknowledged_by_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('acknowledged_at')->nullable();
            $table->boolean('escalated')->default(false);
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            
            // Indexing
            $table->index('risk_assessment_id');
            $table->index('trigger_source');
            $table->index('acknowledged_at');
            $table->index('escalated');
            $table->index('resolved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_alerts');
    }
};
