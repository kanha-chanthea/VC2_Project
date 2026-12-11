<?php

namespace App\Console\Commands;

use App\Models\Agreement;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckAgreementStatuses extends Command
{
    protected $signature = 'app:check-agreement-statuses';
    protected $description = 'Daily check: update agreement statuses based on end_date (Expired / Expiring)';

    /**
     * Execute the console command.
     *
     * Daily maintenance that ensures agreement statuses stay in sync
     * with their end_date values. This catches cases where:
     *  - end_date has passed but the trigger didn't fire
     *  - an Active agreement is now within 90 days of expiring
     *  - time has naturally advanced past end_dates
     */
    public function handle(): int
    {
        $now = Carbon::now();
        $threeMonths = $now->copy()->addMonths(3);
        $updated = 0;

        // ── 1. Mark agreements past their end_date as Expired ──────────────
        $expired = Agreement::whereNotNull('end_date')
            ->where('end_date', '<', $now)
            ->whereNotIn('status', [Agreement::STATUS_EXPIRED, Agreement::STATUS_TERMINATED])
            ->get();

        foreach ($expired as $agreement) {
            $agreement->update(['status' => Agreement::STATUS_EXPIRED]);
            $this->logStatusChange($agreement, Agreement::STATUS_EXPIRED);
            $updated++;
        }

        // ── 2. Mark Active agreements within 90 days as Expiring ───────────
        $expiring = Agreement::whereNotNull('end_date')
            ->where('end_date', '>=', $now)
            ->where('end_date', '<=', $threeMonths)
            ->where('status', Agreement::STATUS_ACTIVE)
            ->get();

        foreach ($expiring as $agreement) {
            $agreement->update(['status' => Agreement::STATUS_EXPIRING]);
            $this->logStatusChange($agreement, Agreement::STATUS_EXPIRING);
            $updated++;
        }

        $this->info("Checked agreement statuses: {$updated} updated.");
        return Command::SUCCESS;
    }

    private function logStatusChange(Agreement $agreement, string $newStatus): void
    {
        ActivityLog::create([
            'user_id'     => 1, // System user ID (fallback)
            'module'      => 'agreement',
            'module_id'   => $agreement->id,
            'action'      => 'status_changed',
            'description' => "System auto-changed agreement status to {$newStatus}: {$agreement->title}",
        ]);
    }
}
