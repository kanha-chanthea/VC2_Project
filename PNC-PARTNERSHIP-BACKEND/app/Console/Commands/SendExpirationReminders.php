<?php

namespace App\Console\Commands;

use App\Models\Agreement;
use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Console\Command;

class SendExpirationReminders extends Command
{
    protected $signature = 'app:send-expiration-reminders';
    protected $description = 'Send notifications for agreements and partners approaching expiration';

    public function handle(): void
    {
        $milestones = [90, 30, 7, 0];

        foreach ($milestones as $days) {
            $date = now()->addDays($days)->format('Y-m-d');

            // Agreement reminders
            $agreements = Agreement::where('status', 'active')
                ->where('end_date', $date)
                ->get();

            foreach ($agreements as $agreement) {
                $message = $days === 0
                    ? "Agreement '{$agreement->title}' (Code: {$agreement->agreement_code}) expires today."
                    : "Agreement '{$agreement->title}' (Code: {$agreement->agreement_code}) will expire in {$days} days.";

                $userIds = array_filter([
                    $agreement->responsible_user_id,
                    $agreement->created_by,
                ]);

                // Respect user notification preferences
                $disabledIds = NotificationPreference::disabledUserIds(Notification::TYPE_AGREEMENT_EXPIRY);
                $userIds = array_diff($userIds, $disabledIds);

                if (empty($userIds)) {
                    continue;
                }

                Notification::createForUsers(
                    $userIds,
                    Notification::TYPE_AGREEMENT_EXPIRY,
                    'Agreement Expiration Notice',
                    $message,
                    $agreement,
                );

                $this->info("Reminder sent for agreement #{$agreement->agreement_code} ({$days} days).");
            }

            // Partner reminders
            $partners = Partner::whereNotNull('end_at')
                ->whereDate('end_at', $date)
                ->get();

            foreach ($partners as $partner) {
                $message = $days === 0
                    ? "Partnership with '{$partner->partner_name}' expires today."
                    : "Partnership with '{$partner->partner_name}' will expire in {$days} days.";

                $userIds = array_filter([
                    $partner->user_id,
                ]);

                // Respect user notification preferences
                $disabledIds = NotificationPreference::disabledUserIds(Notification::TYPE_AGREEMENT_EXPIRY);
                $userIds = array_diff($userIds, $disabledIds);

                if (empty($userIds)) {
                    continue;
                }

                Notification::createForUsers(
                    $userIds,
                    Notification::TYPE_AGREEMENT_EXPIRY,
                    'Partnership Expiration Notice',
                    $message,
                    $partner,
                );

                $this->info("Reminder sent for partner #{$partner->partner_code} ({$days} days).");
                $this->info("Reminder sent for partner #{$partner->id} ({$days} days).");
            }
        }

        $this->info('Expiration reminders sent successfully.');
    }
}
