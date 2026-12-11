<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Partner;
use App\Models\PartnerContact;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function partnerOfficerStats(): JsonResponse
    {
        $totalPartners = Partner::count();
        $activePartners = Partner::where('status', 'active')->count();
        $activeMous = Agreement::where('status', Agreement::STATUS_ACTIVE)->count();

        $expiredMous = Agreement::where('status', Agreement::STATUS_EXPIRED)
            ->with('partner:id,partner_name')
            ->orderBy('end_date', 'desc')
            ->get()
            ->map(fn ($agreement) => [
                'id' => $agreement->id,
                'title' => $agreement->title,
                'agreement_code' => $agreement->agreement_code,
                'partner_name' => $agreement->partner->partner_name,
                'end_date' => $agreement->end_date?->toISOString(),
            ]);

        $expiringSoon = Agreement::expiringSoon(30)
            ->with('partner:id,partner_name')
            ->orderBy('end_date')
            ->get()
            ->map(fn ($agreement) => [
                'id' => $agreement->id,
                'title' => $agreement->title,
                'agreement_code' => $agreement->agreement_code,
                'partner_name' => $agreement->partner->partner_name,
                'end_date' => $agreement->end_date?->toISOString(),
            ]);

        return $this->respondOk([
            'totalPartners' => $totalPartners,
            'activePartners' => $activePartners,
            'activeMous' => $activeMous,
            'expiredMous' => $expiredMous,
            'expiringSoon' => $expiringSoon,
        ], 'Partner officer dashboard stats retrieved successfully.');
    }

    public function stats(): JsonResponse
    {
        $totalPartners = Partner::withoutGlobalScope('not_deleted')->count();
        $activePartners = Partner::withoutGlobalScope('not_deleted')->where('status', 'active')->count();
        $inactivePartners = Partner::withoutGlobalScope('not_deleted')->where('status', 'inactive')->count();
        $totalContacts = PartnerContact::count();
        $activeContacts = PartnerContact::count();
        $totalAgreements = Agreement::count();
        $pendingAgreements = Agreement::where('status', 'draft')->count();
        $totalUsers = User::count();

        $now = Carbon::now();
        $threeMonths = Carbon::now()->addMonths(3)->endOfDay();

        $activeWithEnd = Partner::withoutGlobalScope('not_deleted')
            ->where('status', 'active')
            ->whereNotNull('end_date')
            ->get();

        $expiring = 0;
        $expired = 0;

        foreach ($activeWithEnd as $partner) {
            $end = Carbon::parse($partner->end_date);
            if ($end->lessThan($now)) {
                $expired++;
            } elseif ($end->lessThanOrEqualTo($threeMonths)) {
                $expiring++;
            }
        }

        $barData = [
            ['label' => 'Active', 'count' => $activePartners - $expiring - $expired],
            ['label' => 'Expiring', 'count' => $expiring],
            ['label' => 'Inactive', 'count' => $inactivePartners],
            ['label' => 'Expired', 'count' => $expired],
        ];

        return $this->respondOk([
            'totalPartners' => $totalPartners,
            'activePartners' => $activePartners,
            'inactivePartners' => $inactivePartners,
            'totalContacts' => $totalContacts,
            'activeContacts' => $activeContacts,
            'totalAgreements' => $totalAgreements,
            'pendingAgreements' => $pendingAgreements,
            'totalUsers' => $totalUsers,
            'barData' => $barData,
        ], 'Dashboard stats retrieved successfully.');
    }

    public function managerStats(): JsonResponse
    {
        $totalPartners = Partner::count();

        $activePartners = Partner::where('status', 'active')
            ->count();

        $activeMous = Agreement::active()
            ->count();

        $expiringSoon = Agreement::expiringSoon(90)
            ->count();

        return $this->respondOk([
            'totalPartners' => $totalPartners,
            'activePartners' => $activePartners,
            'activeMous' => $activeMous,
            'expiringSoon' => $expiringSoon,
        ], 'Manager dashboard statistics retrieved successfully.');
    }

    public function recentActivity(Request $request): JsonResponse
    {
        $limit = $request->integer('limit', 10);
        $logs = \App\Models\ActivityLog::with('user')
            ->latest()
            ->limit($limit)
            ->get();

        $activities = $logs->map(fn ($log) => [
            'id' => $log->id,
            'type' => $log->module ?? 'system',
            'action' => $log->action,
            'description' => $log->description,
            'user' => $log->user?->name ?? 'System',
            'createdAt' => $log->created_at?->toISOString(),
        ]);

        return $this->respondOk($activities, 'Recent activity retrieved successfully.');
    }
}
