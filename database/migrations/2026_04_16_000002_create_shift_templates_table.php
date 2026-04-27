<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');

            $table->string('name');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('shift_type', ['morning', 'evening', 'night', 'custom'])->default('custom');
            $table->enum('pattern_type', ['weekly', 'bi_weekly'])->default('weekly');

            // Active days as JSON: {0: true, 1: true, 2: false, ...} (0=Monday, 6=Sunday)
            $table->json('active_days')->default('{"0": true, "1": true, "2": true, "3": true, "4": true, "5": false, "6": false}');

            $table->boolean('is_active')->default(true);
            $table->text('description')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['company_id']);
            $table->index(['department_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_templates');
    }
};
