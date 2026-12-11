<?php

namespace App\Console\Commands;

use App\Models\Agreement;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Console\Command;

class SendReportingDeadlineReminders extends Command
{
    protected $signature = 'app:send-reporting-deadline-reminders';
    protected $description = 'Send notifications for upcoming reporting deadlines on agreements';

    public function handle(): void
    {
        $milestones = [30, 14, 7, 1, 0];

        foreach ($milestones as $days) {
            $targetDate = now()->addDays($days)->format('Y-m-d');

            // Agreements with reporting requirements that end on the target date
            $agreements = Agreement::where('status', Agreement::STATUS_ACTIVE)
                ->whereNotNull('reporting_requirement')
                ->whereNotNull('end_date')
                ->whereDate('end_date', $targetDate)
                ->get();

            foreach ($agreements as $agreement) {
                $reportingInfo = $agreement->reporting_requirement;

                $message = $days === 0
                    ? "Reporting deadline is today for agreement '{$agreement->title}' (Code: {$agreement->agreement_code}). Requirement: {$reportingInfo}"
                    : "Reporting deadline for agreement '{$agreement->title}' (Code: {$agreement->agreement_code}) is due in {$days} days. Requirement: {$reportingInfo}";

                $userIds = array_filter([
                    $agreement->responsible_user_id,
                    $agreement->created_by,
                ]);

                // Respect user notification preferences
                $disabledIds = NotificationPreference::disabledUserIds(Notification::TYPE_REPORTING_DEADLINE);
                $userIds = array_diff($userIds, $disabledIds);

                if (empty($userIds)) {
                    continue;
                }

                Notification::createForUsers(
                    $userIds,
                    Notification::TYPE_REPORTING_DEADLINE,
                    'Reporting Deadline Reminder',
                    $message,
                    $agreement,
                );

                $this->info("Reporting reminder sent for agreement #{$agreement->agreement_code} ({$days} days).");
            }
        }

        $this->info('Reporting deadline reminders sent successfully.');
    }
}
