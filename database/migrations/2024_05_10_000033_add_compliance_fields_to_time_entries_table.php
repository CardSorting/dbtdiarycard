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
        Schema::table('time_entries', function (Blueprint $table) {
            // Approval workflow
            $table->foreignId('approved_by_id')->nullable()->after('created_by_id')
                  ->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable()->after('approved_by_id');
            
            // Audit trail
            $table->dateTime('original_clock_in')->nullable()->after('approved_at');
            $table->dateTime('original_clock_out')->nullable()->after('original_clock_in');
            $table->text('modification_reason')->nullable()->after('original_clock_out');
            
            // Payment classification
            $table->boolean('is_overtime')->default(false)->after('modification_reason');
            
            // Work categorization
            $table->string('work_type_id')->nullable()->after('is_overtime');
            
            // Create an index on approval status for faster queries
            $table->index(['status', 'organization_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('time_entries', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['status', 'organization_id']);
            
            // Drop columns in reverse order
            $table->dropColumn('work_type_id');
            $table->dropColumn('is_overtime');
            $table->dropColumn('modification_reason');
            $table->dropColumn('original_clock_out');
            $table->dropColumn('original_clock_in');
            $table->dropColumn('approved_at');
            
            // Drop foreign key constraint
            $table->dropForeign(['approved_by_id']);
            $table->dropColumn('approved_by_id');
        });
    }
};
