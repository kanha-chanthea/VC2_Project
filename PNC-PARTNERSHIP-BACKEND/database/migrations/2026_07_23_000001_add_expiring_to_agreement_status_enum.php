<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE agreements MODIFY COLUMN status ENUM('Draft', 'Active', 'Expired', 'Expiring', 'Renewed', 'Terminated') NOT NULL DEFAULT 'Draft'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE agreements MODIFY COLUMN status ENUM('Draft', 'Active', 'Expired', 'Renewed', 'Terminated') NOT NULL DEFAULT 'Draft'");
    }
};
