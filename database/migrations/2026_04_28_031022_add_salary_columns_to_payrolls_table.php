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
        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('basic_salary', 12, 2)->nullable();
            $table->decimal('bonus', 12, 2)->nullable()->default(0);
            $table->decimal('deduction', 12, 2)->nullable()->default(0);
            $table->decimal('net_salary', 12, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            $table->dropColumn(['basic_salary', 'bonus', 'deduction', 'net_salary']);
        });
    }
};
