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
        Schema::create('ua_tests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->uuid('conducted_by_id');
            $table->datetime('test_date');
            $table->string('test_type')->nullable(); // e.g., "10 panel", "12 panel", etc.
            $table->json('substances_tested')->nullable();
            $table->json('positive_results')->nullable();
            $table->boolean('refused')->default(false);
            $table->string('sample_temperature')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('verified_by_id')->nullable();
            $table->datetime('verified_at')->nullable();
            $table->timestamps();

            $table->foreign('client_id')
                  ->references('id')
                  ->on('clients')
                  ->onDelete('cascade');
                  
            $table->foreign('conducted_by_id')
                  ->references('id')
                  ->on('peer_mentors')
                  ->onDelete('cascade');
                  
            $table->foreign('verified_by_id')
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
        Schema::dropIfExists('ua_tests');
    }
};
