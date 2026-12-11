<?php

namespace App\Console\Commands;

use App\Models\Grant;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Console\Command;

class SendGrantDeadlineReminders extends Command
{
    protected $signature = 'app:send-grant-deadline-reminders';
    protected $description = 'Send notifications for upcoming grant deadlines';

    public function handle(): void
    {
        $milestones = [90, 60, 30, 14, 7, 1, 0];

        foreach ($milestones as $days) {
            $targetDate = now()->addDays($days)->format('Y-m-d');

            // Check for grant end dates
            $grants = Grant::whereNotNull('end_date')
                ->whereDate('end_date', $targetDate)
                ->get();

            foreach ($grants as $grant) {
                $message = $days === 0
                    ? "Grant '{$grant->project_name}' (Amount: {$grant->grant_amount}) deadline is today."
                    : "Grant '{$grant->project_name}' (Amount: {$grant->grant_amount}) deadline is in {$days} days.";

                $userIds = array_filter([
                    $grant->responsible_user_id,
                ]);

                // Respect user notification preferences
                $disabledIds = NotificationPreference::disabledUserIds(Notification::TYPE_GRANT_DEADLINE);
                $userIds = array_diff($userIds, $disabledIds);

                if (empty($userIds)) {
                    continue;
                }

                Notification::createForUsers(
                    $userIds,
                    Notification::TYPE_GRANT_DEADLINE,
                    'Grant Deadline Reminder',
                    $message,
                    $grant,
                );

                $this->info("Grant reminder sent for '{$grant->project_name}' ({$days} days).");
            }

            // Also check for grant reporting deadlines if report frequency is set
            if ($days > 0) {
                $reportDeadlineGrants = Grant::whereNotNull('reporting_frequency')
                    ->whereNotNull('end_date')
                    ->get()
                    ->filter(function (Grant $grant) use ($days) {
                        $daysUntilEnd = now()->diffInDays($grant->end_date, false);
                        return $daysUntilEnd >= 0 && (int) round($daysUntilEnd) === $days;
                    });

                foreach ($reportDeadlineGrants as $grant) {
                    $message = $days === 0
                        ? "Grant reporting deadline is today for '{$grant->project_name}'. Frequency: {$grant->reporting_frequency}."
                        : "Grant reporting deadline for '{$grant->project_name}' is in {$days} days. Frequency: {$grant->reporting_frequency}.";

                    $userIds = array_filter([
                        $grant->responsible_user_id,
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
                        'Grant Reporting Deadline Reminder',
                        $message,
                        $grant,
                    );

                    $this->info("Grant reporting reminder sent for '{$grant->project_name}' ({$days} days).");
                }
            }
        }

        $this->info('Grant deadline reminders sent successfully.');
    }
}
