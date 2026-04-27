<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->foreignId('leave_policy_id')->nullable()->after('employee_id')->constrained('leave_policies')->nullOnDelete();
            $table->foreignId('manager_id')->nullable()->after('leave_policy_id')->constrained('employees')->nullOnDelete();
            $table->integer('requested_days')->default(1)->after('reason');
            $table->text('manager_comment')->nullable()->after('requested_days');
            $table->text('admin_comment')->nullable()->after('manager_comment');
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropForeign(['leave_policy_id']);
            $table->dropForeign(['manager_id']);
            $table->dropColumn(['leave_policy_id', 'manager_id', 'requested_days', 'manager_comment', 'admin_comment']);
        });
    }
};
