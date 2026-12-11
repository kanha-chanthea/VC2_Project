<?php

use App\Console\Commands\SendExpirationReminders;
use App\Console\Commands\SendGrantDeadlineReminders;
use App\Console\Commands\SendMeetingReminders;
use App\Console\Commands\SendReportingDeadlineReminders;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ─── Notification Reminders (Daily at 8:00 AM) ─────────────────────────────

Schedule::command(SendExpirationReminders::class)->dailyAt('08:00');
Schedule::command(SendReportingDeadlineReminders::class)->dailyAt('08:15');
Schedule::command(SendGrantDeadlineReminders::class)->dailyAt('08:30');
Schedule::command(SendMeetingReminders::class)->dailyAt('08:45');

// ─── Agreement Status Maintenance (Daily at midnight) ──────────────────────

Schedule::command(\App\Console\Commands\CheckAgreementStatuses::class)->dailyAt('00:00');
