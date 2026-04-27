<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_swaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->foreignId('from_shift_id')->constrained('shifts')->onDelete('cascade');
            $table->foreignId('to_shift_id')->constrained('shifts')->onDelete('cascade');
            $table->foreignId('requester_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('reason')->nullable();
            $table->text('comment')->nullable();

            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['company_id']);
            $table->index(['from_shift_id']);
            $table->index(['to_shift_id']);
            $table->index(['requester_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_swaps');
    }
};
