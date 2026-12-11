<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Handle any null, 'lead', 'churned', or 'planning' statuses before adding constraint
        DB::table('partners')
            ->whereNull('status')
            ->orWhere('status', 'lead')
            ->orWhere('status', 'planning')
            ->update(['status' => 'active']);

        DB::table('partners')
            ->where('status', 'churned')
            ->update(['status' => 'inactive']);

        // Now alter the column to ENUM with only the 4 allowed values
        DB::statement("ALTER TABLE partners MODIFY COLUMN status ENUM('active', 'inactive', 'expiring', 'expired') NOT NULL DEFAULT 'active'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE partners MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'active'");
    }
};
