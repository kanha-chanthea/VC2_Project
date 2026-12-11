<?php

namespace App\Observers;

use App\Models\Agreement;
use App\Models\ActivityLog;
use Carbon\Carbon;

class AgreementObserver
{
    /**
     * Handle the Agreement "updating" event.
     * Logs automatic status changes triggered by end_date modifications.
     * The actual status change is handled by the database trigger.
     */
    public function updating(Agreement $agreement): void
    {
        // Only act when end_date is actually changing
        if (! $agreement->isDirty('end_date')) {
            return;
        }

        $originalEndDate = $agreement->getOriginal('end_date');
        $newEndDate = $agreement->end_date;

        if (is_null($newEndDate)) {
            return; // No automatic logic for null end_date
        }

        $now = Carbon::now();
        $newDate = Carbon::parse($newEndDate);

        // Determine what the trigger will set, so we can log it
        $autoStatus = null;

        if ($newDate->lessThan($now)) {
            $autoStatus = Agreement::STATUS_EXPIRED;
        } elseif ($newDate->lessThanOrEqualTo($now->copy()->addMonths(3))) {
            $autoStatus = Agreement::STATUS_EXPIRING;
        } elseif (
            ! is_null($originalEndDate) &&
            in_array($agreement->getOriginal('status'), [Agreement::STATUS_EXPIRING, Agreement::STATUS_EXPIRED])
        ) {
            $autoStatus = Agreement::STATUS_RENEWED;
        }

        if ($autoStatus && $autoStatus !== $agreement->getOriginal('status')) {
            // Log activity for the auto-status change
            if ($userId = auth()->id()) {
                ActivityLog::create([
                    'user_id'   => $userId,
                    'module'    => 'agreement',
                    'module_id' => $agreement->id,
                    'action'    => 'status_changed',
                    'description' => "Agreement status auto-changed to {$autoStatus} based on end_date update: {$agreement->title}",
                ]);
            }
        }
    }
}
