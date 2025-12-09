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
        Schema::table('company_user', function (Blueprint $table) {
            if (!Schema::hasColumn('company_user', 'company_id')) {
                $table->unsignedBigInteger('company_id')->after('id');
            }

            if (!Schema::hasColumn('company_user', 'user_id')) {
                $table->unsignedBigInteger('user_id')->after('company_id');
            }

            // Add indexes / foreign keys if they don't exist
            $table->index(['company_id', 'user_id']);

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_user', function (Blueprint $table) {
            if (Schema::hasColumn('company_user', 'user_id')) {
                $table->dropForeign([ 'user_id' ]);
                $table->dropColumn('user_id');
            }

            if (Schema::hasColumn('company_user', 'company_id')) {
                $table->dropForeign([ 'company_id' ]);
                $table->dropColumn('company_id');
            }
        });
    }
};
