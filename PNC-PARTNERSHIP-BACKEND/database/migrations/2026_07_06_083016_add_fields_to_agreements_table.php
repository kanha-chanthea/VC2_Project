<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->text('description')->nullable()->after('reporting_requirement');
            $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnDelete()->after('responsible_user_id');
            $table->date('termination_date')->nullable()->after('file_path');
            $table->text('termination_reason')->nullable()->after('termination_date');
            $table->foreignId('terminated_by')->nullable()->constrained('users')->cascadeOnDelete()->after('termination_reason');
            $table->foreignId('parent_agreement_id')->nullable()->constrained('agreements')->cascadeOnDelete()->after('terminated_by');
        });
    }

    public function down(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['terminated_by']);
            $table->dropForeign(['parent_agreement_id']);
            $table->dropColumn(['description', 'created_by', 'termination_date', 'termination_reason', 'terminated_by', 'parent_agreement_id']);
        });
    }
};
