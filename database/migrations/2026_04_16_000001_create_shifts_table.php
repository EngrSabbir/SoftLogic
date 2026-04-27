<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');

            $table->date('shift_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('shift_type', ['morning', 'evening', 'night', 'custom'])->default('custom');
            $table->enum('status', ['draft', 'published', 'locked'])->default('draft');
            $table->text('notes')->nullable();

            $table->timestamps();

            // Unique constraint: one shift per employee per date
            $table->unique(['employee_id', 'shift_date']);

            // Indexes for common queries
            $table->index(['company_id', 'shift_date']);
            $table->index(['department_id']);
            $table->index(['employee_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
