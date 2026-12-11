<?php

namespace App\Console\Commands;

use App\Models\Partner;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateExpiringStatuses extends Command
{
    protected $signature = 'app:update-expiring-statuses';
    protected $description = 'Update partner statuses to expiring or expired based on their end_at dates';

    public function handle(): void
    {
        $now = Carbon::now();
        $threeMonths = Carbon::now()->addMonths(3)->endOfDay();

        // Partners with end_at within the next 3 months → set to 'expiring'
        $expiringCount = Partner::withoutGlobalScope('not_deleted')
            ->whereIn('status', ['active', 'inactive'])
            ->whereNotNull('end_at')
            ->where('end_at', '>=', $now)
            ->where('end_at', '<=', $threeMonths)
            ->where(fn ($q) => $q->where('is_deleted', false)->orWhereNull('is_deleted'))
            ->update(['status' => 'expiring']);

        // Partners with end_at in the past → set to 'expired'
        $expiredCount = Partner::withoutGlobalScope('not_deleted')
            ->whereIn('status', ['active', 'expiring'])
            ->whereNotNull('end_at')
            ->where('end_at', '<', $now)
            ->where(fn ($q) => $q->where('is_deleted', false)->orWhereNull('is_deleted'))
            ->update(['status' => 'expired']);

        // Partners that were 'expiring' or 'expired' but whose end_at is now NULL or
        // beyond 3 months → reset back to 'active' (covers manual date corrections)
        $resetCount = Partner::withoutGlobalScope('not_deleted')
            ->whereIn('status', ['expiring', 'expired'])
            ->where(fn ($q) => $q->whereNull('end_at')->orWhere('end_at', '>', $threeMonths))
            ->where(fn ($q) => $q->where('is_deleted', false)->orWhereNull('is_deleted'))
            ->update(['status' => 'active']);

        $this->info("Updated {$expiringCount} partner(s) to 'expiring' status.");
        $this->info("Updated {$expiredCount} partner(s) to 'expired' status.");
        $this->info("Reset {$resetCount} partner(s) to 'active' status (end_at no longer within 3 months).");
    }
}
