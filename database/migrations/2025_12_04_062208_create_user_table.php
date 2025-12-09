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
        Schema::create('user', function (Blueprint $table) {
            // composite primary key of company_id and user_id
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            // foreign key to users table
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // composite primary key of company_id and user_id 
            $table->primary(['company_id', 'user_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
    }
};
