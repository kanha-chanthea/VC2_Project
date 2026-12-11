<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\AgreementCategory;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Full analytics dashboard — KPI cards, charts, top partners.
     */
    public function dashboard(): JsonResponse
    {
        // ── KPI Cards ──────────────────────────────────────────────────────
        $totalPartners = Partner::count();
        $activePartners = Partner::where('status', 'Active')->count();
        $totalAgreements = Agreement::count();
        $activeAgreements = Agreement::where('status', Agreement::STATUS_ACTIVE)->count();
        $expiredAgreements = Agreement::where('status', Agreement::STATUS_EXPIRED)->count();
        $expiringSoon = Agreement::where('status', Agreement::STATUS_EXPIRING)
            ->orWhere(function ($q) {
                $q->where('status', Agreement::STATUS_ACTIVE)
                  ->whereNotNull('end_date')
                  ->where('end_date', '>=', now())
                  ->where('end_date', '<=', now()->addDays(30));
            })
            ->count();

        // ── Partners by Industry ───────────────────────────────────────────
        $partnersByIndustry = Partner::select('industry', DB::raw('count(*) as count'))
            ->whereNotNull('industry')
            ->groupBy('industry')
            ->orderByDesc('count')
            ->get()
            ->map(fn ($item) => [
                'industry' => $item->industry,
                'count'    => (int) $item->count,
            ]);

        // ── Partners by Organization Type ──────────────────────────────────
        $partnersByOrgType = Partner::select('organization_type', DB::raw('count(*) as count'))
            ->whereNotNull('organization_type')
            ->groupBy('organization_type')
            ->orderByDesc('count')
            ->get()
            ->map(fn ($item) => [
                'type'  => $item->organization_type,
                'count' => (int) $item->count,
            ]);

        // ── Agreement Status Distribution ──────────────────────────────────
        $agreementStatus = Agreement::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->orderByDesc('count')
            ->get()
            ->map(fn ($item) => [
                'status' => $item->status,
                'count'  => (int) $item->count,
            ]);

        // ── Agreement Category Distribution ────────────────────────────────
        $agreementCategories = AgreementCategory::withCount('agreements')
            ->having('agreements_count', '>', 0)
            ->orderByDesc('agreements_count')
            ->get()
            ->map(fn ($item) => [
                'category' => $item->category_name,
                'count'    => $item->agreements_count,
                'color'    => $item->color ?? '#6366f1',
            ]);

        // ── Top Strategic Partners (Top 10) ────────────────────────────────
        $topPartners = Partner::withCount(['agreements as total_agreements'])
            ->withCount(['agreements as active_agreements' => function ($q) {
                $q->where('status', Agreement::STATUS_ACTIVE);
            }])
            ->withMax('agreements', 'updated_at')
            ->having('total_agreements', '>', 0)
            ->orderByDesc('active_agreements')
            ->orderByDesc('total_agreements')
            ->limit(10)
            ->get()
            ->map(fn ($item, $idx) => [
                'rank'              => $idx + 1,
                'partner_name'      => $item->partner_name,
                'industry'          => $item->industry,
                'organization_type' => $item->organization_type,
                'total_agreements'  => (int) $item->total_agreements,
                'active_agreements' => (int) $item->active_agreements,
                'last_updated'      => $item->agreements_max_updated_at
                    ? \Carbon\Carbon::parse($item->agreements_max_updated_at)->toDateString()
                    : null,
            ]);

        return $this->respondOk([
            'kpis' => [
                'total_partners'           => $totalPartners,
                'active_partners'          => $activePartners,
                'total_agreements'         => $totalAgreements,
                'active_agreements'        => $activeAgreements,
                'expired_agreements'       => $expiredAgreements,
                'expiring_soon_agreements' => $expiringSoon,
            ],
            'partners_by_industry'          => $partnersByIndustry,
            'partners_by_organization_type' => $partnersByOrgType,
            'agreement_status_distribution' => $agreementStatus,
            'agreement_category_distribution' => $agreementCategories,
            'top_strategic_partners'        => $topPartners,
        ], 'Analytics dashboard retrieved successfully.');
    }

    /**
     * Partnership growth over time, grouped by month / quarter / year.
     * Pads with zero-count periods to produce a proper line chart.
     */
    public function partnershipGrowth(Request $request): JsonResponse
    {
        $period = $request->query('period', 'month');

        // Build SQL expression for period grouping
        $periodSql = match ($period) {
            'quarter' => "CONCAT(YEAR(created_at), ' - Q', QUARTER(created_at))",
            'year'    => "YEAR(created_at)",
            default   => "DATE_FORMAT(created_at, '%Y-%m')",
        };

        // Label formatting callback
        $formatLabel = match ($period) {
            'quarter' => function (string $raw): string {
                $parts = explode(' - Q', $raw);
                $year = $parts[0];
                $q = $parts[1] ?? '1';
                return "Q{$q} {$year}";
            },
            'year' => fn (string $raw) => $raw,
            default => function (string $raw): string {
                [$year, $month] = explode('-', $raw);
                $months = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                           'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                return $months[(int) $month] . " {$year}";
            },
        };

        // ── 1. Get actual data grouped by period ───────────────────────────
        $rows = Partner::query()
            ->select(DB::raw("{$periodSql} as period_label"), DB::raw('count(*) as count'))
            ->groupBy(DB::raw('period_label'))
            ->get();

        $periodCounts = [];
        foreach ($rows as $row) {
            $periodCounts[$row->period_label] = (int) $row->count;
        }

        // ── 2. Generate a full range of period labels ──────────────────────
        // Show at least 12 months / 4 quarters / 3 years
        $now = now();
        $rangeStart = match ($period) {
            'quarter' => (clone $now)->subQuarters(3)->startOfQuarter(),
            'year'    => (clone $now)->subYears(2)->startOfYear(),
            default   => (clone $now)->subMonths(11)->startOfMonth(),
        };

        // Extend range if there are partners created before it
        $firstPartner = Partner::orderBy('created_at')->first();
        if ($firstPartner) {
            $adjustedStart = match ($period) {
                'quarter' => (clone $firstPartner->created_at)->startOfQuarter(),
                'year'    => (clone $firstPartner->created_at)->startOfYear(),
                default   => (clone $firstPartner->created_at)->startOfMonth(),
            };
            if ($adjustedStart < $rangeStart) {
                $rangeStart = $adjustedStart;
            }
        }

        // Walk through each period building cumulative data
        $cursor = clone $rangeStart;
        $labels = [];
        $cumulativeData = [];
        $cumulative = 0;

        while ($cursor <= $now) {
            $rawLabel = match ($period) {
                'quarter' => $cursor->format('Y') . ' - Q' . $cursor->quarter,
                'year'    => (string) $cursor->year,
                default   => $cursor->format('Y-m'),
            };

            $cumulative += $periodCounts[$rawLabel] ?? 0;
            $labels[] = $formatLabel($rawLabel);
            $cumulativeData[] = $cumulative;

            match ($period) {
                'quarter' => $cursor->addQuarter(),
                'year'    => $cursor->addYear(),
                default   => $cursor->addMonth(),
            };
        }

        return $this->respondOk([
            'labels' => $labels,
            'data'   => $cumulativeData,
        ], 'Partnership growth data retrieved successfully.');
    }
}
