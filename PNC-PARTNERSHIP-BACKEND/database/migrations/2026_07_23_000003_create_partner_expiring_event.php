<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Only create the event if the scheduler is running (skip SET GLOBAL — requires SUPER privilege)
        $schedulerOn = DB::select("SHOW VARIABLES LIKE 'event_scheduler'");

        if (empty($schedulerOn) || strtolower($schedulerOn[0]->Value) !== 'on') {
            return;
        }

        // Drop existing event if it exists
        DB::statement('DROP EVENT IF EXISTS update_partner_expiring_statuses');

        // Create a daily event that updates partner statuses
        DB::statement("
            CREATE EVENT update_partner_expiring_statuses
            ON SCHEDULE EVERY 1 DAY
            STARTS CURRENT_TIMESTAMP
            DO
            BEGIN
                -- Update to 'expiring' when end_at is within 3 months from now
                UPDATE partners
                SET status = 'expiring',
                    updated_at = NOW()
                WHERE status IN ('active', 'inactive')
                    AND end_at IS NOT NULL
                    AND end_at <= DATE_ADD(NOW(), INTERVAL 3 MONTH)
                    AND end_at >= NOW()
                    AND (is_deleted IS NULL OR is_deleted = 0);

                -- Update to 'expired' when end_at is in the past
                UPDATE partners
                SET status = 'expired',
                    updated_at = NOW()
                WHERE status IN ('active', 'expiring')
                    AND end_at IS NOT NULL
                    AND end_at < NOW()
                    AND (is_deleted IS NULL OR is_deleted = 0);
            END
        ");
    }

    public function down(): void
    {
        DB::statement('DROP EVENT IF EXISTS update_partner_expiring_statuses');
    }
};
