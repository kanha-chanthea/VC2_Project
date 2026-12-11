<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Console\Command;

class SendMeetingReminders extends Command
{
    protected $signature = 'app:send-meeting-reminders';
    protected $description = 'Send notifications for upcoming scheduled meetings and activities';

    public function handle(): void
    {
        $milestones = [7, 3, 1, 0];

        foreach ($milestones as $days) {
            $targetDate = now()->addDays($days)->format('Y-m-d');

            // Activity meetings
            $activities = Activity::whereDate('activity_date', $targetDate)->get();

            foreach ($activities as $activity) {
                $message = $days === 0
                    ? "Activity '{$activity->title}' (Type: {$activity->activity_type}) is scheduled for today."
                    : "Activity '{$activity->title}' (Type: {$activity->activity_type}) is scheduled in {$days} days.";

                if ($activity->location) {
                    $message .= " Location: {$activity->location}.";
                }

                $userIds = array_filter([
                    $activity->created_by,
                ]);

                // Respect user notification preferences
                $disabledIds = NotificationPreference::disabledUserIds(Notification::TYPE_SCHEDULED_MEETING);
                $userIds = array_diff($userIds, $disabledIds);

                if (empty($userIds)) {
                    continue;
                }

                Notification::createForUsers(
                    $userIds,
                    Notification::TYPE_SCHEDULED_MEETING,
                    'Scheduled Activity Reminder',
                    $message,
                    $activity,
                );

                $this->info("Meeting reminder sent for activity '{$activity->title}' ({$days} days).");
            }

        }

        $this->info('Meeting reminders sent successfully.');
    }
}
