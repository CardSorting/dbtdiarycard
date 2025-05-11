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
        Schema::create('class_instances', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('class_schedule_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('gender_restriction');
            $table->datetime('start_time');
            $table->datetime('end_time');
            $table->boolean('is_canceled')->default(false);
            $table->timestamps();
            
            $table->foreign('class_schedule_id')
                  ->references('id')
                  ->on('class_schedules')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_instances');
    }
};
