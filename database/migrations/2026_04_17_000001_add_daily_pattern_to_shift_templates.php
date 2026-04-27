<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shift_templates', function (Blueprint $table) {
            // Add new columns for daily pattern support
            $table->string('duration_type')->default('fixed')->comment('fixed or rotating');
            $table->integer('rotation_days')->nullable()->comment('Days to rotate if rotating pattern');
            $table->integer('days_duration')->default(365)->comment('How many days to generate shifts for');
            $table->date('end_date')->nullable()->comment('When to stop generating shifts');
        });

        // Update the pattern_type enum to include 'daily'
        // Note: We need to modify the enum values
        DB::statement("ALTER TABLE shift_templates MODIFY COLUMN pattern_type ENUM('daily', 'weekly', 'bi_weekly') DEFAULT 'daily'");
    }

    public function down(): void
    {
        Schema::table('shift_templates', function (Blueprint $table) {
            $table->dropColumn(['duration_type', 'rotation_days', 'days_duration', 'end_date']);
        });

        // Rollback enum
        DB::statement("ALTER TABLE shift_templates MODIFY COLUMN pattern_type ENUM('weekly', 'bi_weekly') DEFAULT 'weekly'");
    }
};
