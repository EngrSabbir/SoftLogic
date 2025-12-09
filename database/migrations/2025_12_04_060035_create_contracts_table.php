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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            //  Foreign keys emulating relationships with employees and designations
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            //  Foreign key for designations table
            $table->foreignId('designation_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            //  Rate type: daily or monthly and rate amount
            $table->enum('rate_type', ['daily', 'monthly']);
            //  Rate amount for the contract 
            $table->decimal('rate', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
