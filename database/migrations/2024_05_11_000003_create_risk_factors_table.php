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
        Schema::create('risk_factors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('risk_assessment_id')->constrained('risk_assessments')->onDelete('cascade');
            $table->string('factor_type');
            $table->float('factor_value');
            $table->json('factor_details')->nullable();
            $table->float('contribution_weight')->default(1.0);
            $table->timestamps();
            
            // Indexing
            $table->index('risk_assessment_id');
            $table->index('factor_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('risk_factors');
    }
};
