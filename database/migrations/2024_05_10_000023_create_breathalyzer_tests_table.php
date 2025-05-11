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
        Schema::create('breathalyzer_tests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->uuid('conducted_by_id');
            $table->datetime('test_date');
            $table->decimal('bac_level', 5, 3)->nullable(); // Blood Alcohol Content level (0.000 to 0.999)
            $table->string('device_used')->nullable(); // Model/name of breathalyzer device
            $table->string('device_calibration_date')->nullable(); 
            $table->boolean('refused')->default(false);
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
        Schema::dropIfExists('breathalyzer_tests');
    }
};
