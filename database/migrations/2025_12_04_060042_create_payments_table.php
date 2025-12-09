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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Foreign keys to payrolls and employees tables
            $table->foreignId('payroll_id')->constrained()->onDelete('cascade');
            // foreign key to employees table
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            // Payment amount
            $table->decimal('amount', 10, 2);
            // Payment date
            $table->date('payment_date');
            // Payment method (e.g., cash, bank transfer)
            $table->string('payment_method');
            // Optional transaction reference
            $table->string('transaction_reference')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
