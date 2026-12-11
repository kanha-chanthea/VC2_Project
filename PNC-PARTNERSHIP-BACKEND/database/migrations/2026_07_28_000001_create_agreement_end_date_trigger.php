<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop existing trigger for clean migration
        DB::statement('DROP TRIGGER IF EXISTS auto_update_agreement_status_on_end_date_change');

        // Auto-set agreement status based on end_date whenever end_date is changed:
        //   - end_date in the past              → status = 'Expired'
        //   - end_date within 90 days (3 months) → status = 'Expiring'
        //   - end_date beyond 90 days & was     → status = 'Renewed'
        //     previously Expiring/Expired
        //   - end_date is null                  → keep existing status
        //
        // Only runs when end_date actually changes, to avoid overriding
        // manual status changes on other field updates.
        DB::statement('
            CREATE TRIGGER auto_update_agreement_status_on_end_date_change
            BEFORE UPDATE ON agreements
            FOR EACH ROW
            BEGIN
                IF (OLD.end_date IS NULL AND NEW.end_date IS NOT NULL)
                   OR (OLD.end_date IS NOT NULL AND NEW.end_date IS NOT NULL AND OLD.end_date != NEW.end_date)
                THEN
                    IF NEW.end_date < NOW() THEN
                        SET NEW.status = "Expired";
                    ELSEIF NEW.end_date <= DATE_ADD(NOW(), INTERVAL 3 MONTH) THEN
                        SET NEW.status = "Expiring";
                    ELSEIF OLD.status IN ("Expiring", "Expired") THEN
                        SET NEW.status = "Renewed";
                    END IF;
                END IF;
            END
        ');
    }

    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS auto_update_agreement_status_on_end_date_change');
    }
};
