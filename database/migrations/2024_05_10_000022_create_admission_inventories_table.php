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
        Schema::create('admission_inventories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('client_id');
            $table->uuid('created_by_id');
            $table->datetime('admission_date');
            $table->string('admission_type')->nullable(); // voluntary, court-ordered, etc.
            $table->json('personal_items')->nullable(); // items brought with client
            $table->json('medications')->nullable(); // medications brought with client
            $table->text('medical_notes')->nullable();
            $table->text('special_considerations')->nullable();
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('admission_inventories');
    }
};
