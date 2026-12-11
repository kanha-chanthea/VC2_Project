<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Agreement;
use App\Models\Grant;
use App\Models\Notification;
use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            $this->command->warn('Skipping NotificationSeeder: no users found.');
            return;
        }

        // ─── 1. Agreement Expiry Notifications ────────────────────────────

        $agreements = Agreement::where('status', 'Active')->get();

        foreach ($agreements as $agreement) {
            $userIds = array_filter([
                $agreement->responsible_user_id,
                $agreement->created_by,
            ]);

            foreach ($userIds as $uid) {
                Notification::createForUser(
                    $uid,
                    Notification::TYPE_AGREEMENT_EXPIRY,
                    'Agreement Expiration Notice',
                    "Agreement '{$agreement->title}' (Code: {$agreement->agreement_code}) will expire in "
                        . rand(7, 30) . ' days.',
                    $agreement,
                );
            }
        }

        // ─── 2. Reporting Deadline Notifications ──────────────────────────

        $reportingAgreements = Agreement::whereNotNull('reporting_requirement')
            ->where('status', 'Active')
            ->take(3)
            ->get();

        foreach ($reportingAgreements as $agreement) {
            $userIds = array_filter([
                $agreement->responsible_user_id,
                $agreement->created_by,
            ]);

            foreach ($userIds as $uid) {
                Notification::createForUser(
                    $uid,
                    Notification::TYPE_REPORTING_DEADLINE,
                    'Reporting Deadline Reminder',
                    "Reporting deadline for agreement '{$agreement->title}' (Code: {$agreement->agreement_code}) "
                        . "is due in " . rand(1, 14) . " days. Requirement: {$agreement->reporting_requirement}",
                    $agreement,
                );
            }
        }

        // ─── 3. Grant Deadline Notifications ──────────────────────────────

        $grants = Grant::take(2)->get();

        foreach ($grants as $grant) {
            if ($grant->responsible_user_id) {
                Notification::createForUser(
                    $grant->responsible_user_id,
                    Notification::TYPE_GRANT_DEADLINE,
                    'Grant Deadline Reminder',
                    "Grant '{$grant->project_name}' (Amount: \${$grant->grant_amount}) deadline is in "
                        . rand(30, 60) . ' days.',
                    $grant,
                );
            }
        }

        // ─── 4. Scheduled Meeting Notifications ───────────────────────────

        $activities = Activity::take(3)->get();

        foreach ($activities as $activity) {
            if ($activity->created_by) {
                Notification::createForUser(
                    $activity->created_by,
                    Notification::TYPE_SCHEDULED_MEETING,
                    'Scheduled Activity Reminder',
                    "Activity '{$activity->title}' (Type: {$activity->activity_type}) is scheduled "
                        . ($activity->location ? "at {$activity->location} " : '')
                        . 'in ' . rand(1, 7) . ' days.',
                    $activity,
                );
            }
        }

        // ─── 5. Mark some as read (randomly) ──────────────────────────────

        Notification::inRandomOrder()->take((int) (Notification::count() * 0.4))->each(function ($n) {
            $n->update([
                'is_read' => true,
                'read_at' => now()->subHours(rand(1, 48)),
            ]);
        });

        // ─── 6. Default notification preferences for all users ────────────

        foreach ($users as $user) {
            foreach (Notification::$types as $type) {
                NotificationPreference::firstOrCreate([
                    'user_id' => $user->id,
                    'type' => $type,
                ], [
                    'enabled' => true,
                ]);
            }
        }

        $this->command->info('Seeded ' . Notification::count() . ' sample notifications across ' . $users->count() . ' users.');
        $this->command->info('Seeded default notification preferences for all users.');
    }
}
