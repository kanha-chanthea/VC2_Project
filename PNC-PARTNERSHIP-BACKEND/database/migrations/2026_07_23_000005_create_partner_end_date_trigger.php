<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop any existing trigger (both old and new names) for clean migration
        DB::statement('DROP TRIGGER IF EXISTS reset_partner_status_on_end_date_change');
        DB::statement('DROP TRIGGER IF EXISTS auto_update_partner_status_on_end_date_change');

        // Auto-set partner status based on end_at date whenever end_at is changed:
        //   - end_at in the past              → status = 'expired'
        //   - end_at within 3 months          → status = 'expiring'
        //   - end_at beyond 3 months (was     → status = 'active'
        //     previously expiring/expired)
        //   - end_at is null                  → keep existing status
        //
        // Only runs when end_at actually changes, to avoid overriding
        // manual status changes on other field updates.
        DB::statement('
            CREATE TRIGGER auto_update_partner_status_on_end_date_change
            BEFORE UPDATE ON partners
            FOR EACH ROW
            BEGIN
                IF (OLD.end_at IS NULL AND NEW.end_at IS NOT NULL)
                   OR (OLD.end_at IS NOT NULL AND NEW.end_at IS NOT NULL AND OLD.end_at != NEW.end_at)
                THEN
                    IF NEW.end_at < NOW() THEN
                        SET NEW.status = "expired";
                    ELSEIF NEW.end_at <= DATE_ADD(NOW(), INTERVAL 3 MONTH) THEN
                        SET NEW.status = "expiring";
                    ELSEIF OLD.status IN ("expiring", "expired") THEN
                        SET NEW.status = "active";
                    END IF;
                END IF;
            END
        ');
    }

    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS auto_update_partner_status_on_end_date_change');
    }
};
