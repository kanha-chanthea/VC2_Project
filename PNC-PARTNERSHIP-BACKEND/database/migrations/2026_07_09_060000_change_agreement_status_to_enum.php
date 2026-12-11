<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Update existing records to use the new enum format
        DB::table('agreements')
            ->where('status', 'draft')
            ->update(['status' => 'Draft']);
        DB::table('agreements')
            ->where('status', 'active')
            ->update(['status' => 'Active']);
        DB::table('agreements')
            ->where('status', 'expired')
            ->update(['status' => 'Expired']);
        DB::table('agreements')
            ->where('status', 'renewed')
            ->update(['status' => 'Renewed']);
        DB::table('agreements')
            ->where('status', 'terminated')
            ->update(['status' => 'Terminated']);
        DB::table('agreements')
            ->whereIn('status', ['pending_approval', 'approved', 'rejected'])
            ->update(['status' => 'Draft']);

        // Change column to enum
        DB::statement("ALTER TABLE agreements MODIFY COLUMN status ENUM('Draft', 'Active', 'Expired', 'Renewed', 'Terminated') NOT NULL DEFAULT 'Draft'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE agreements MODIFY COLUMN status VARCHAR(255) NOT NULL DEFAULT 'draft'");

        DB::table('agreements')
            ->where('status', 'Draft')
            ->update(['status' => 'draft']);
        DB::table('agreements')
            ->where('status', 'Active')
            ->update(['status' => 'active']);
        DB::table('agreements')
            ->where('status', 'Expired')
            ->update(['status' => 'expired']);
        DB::table('agreements')
            ->where('status', 'Renewed')
            ->update(['status' => 'renewed']);
        DB::table('agreements')
            ->where('status', 'Terminated')
            ->update(['status' => 'terminated']);
    }
};
