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
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->uuid('class_instance_id')->nullable()->after('recorded_by_id');
            
            $table->foreign('class_instance_id')
                  ->references('id')
                  ->on('class_instances')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->dropForeign(['class_instance_id']);
            $table->dropColumn('class_instance_id');
        });
    }
};
