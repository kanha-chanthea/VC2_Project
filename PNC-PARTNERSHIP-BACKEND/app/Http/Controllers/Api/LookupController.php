<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class LookupController extends Controller
{
    public function all(): JsonResponse
    {
        $organizationTypes = DB::table('organization_types')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name');

        $partnershipTypes = DB::table('partnership_types')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name');

        $activityTypes = DB::table('activity_types')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name');

        $agreementTypes = DB::table('agreement_types')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name');

        // Also collect distinct values already in use from partners table
        $existingOrgTypes = DB::table('partners')
            ->whereNotNull('organization_type')
            ->where('organization_type', '!=', '')
            ->distinct()
            ->orderBy('organization_type')
            ->pluck('organization_type');

        $existingPartTypes = DB::table('partners')
            ->whereNotNull('partnership_type')
            ->where('partnership_type', '!=', '')
            ->distinct()
            ->orderBy('partnership_type')
            ->pluck('partnership_type');

        return response()->json([
            'success' => true,
            'data' => [
                'organization_type' => $organizationTypes->merge($existingOrgTypes)->unique()->values(),
                'partnership_type' => $partnershipTypes->merge($existingPartTypes)->unique()->values(),
                'activity_type' => $activityTypes,
                'agreement_type' => $agreementTypes,
            ],
        ]);
    }

    public function byType(string $type): JsonResponse
    {
        $tableMap = [
            'organization_type' => 'organization_types',
            'partnership_type' => 'partnership_types',
            'activity_type' => 'activity_types',
            'agreement_type' => 'agreement_types',
        ];

        if (!isset($tableMap[$type])) {
            return response()->json([
                'success' => false,
                'message' => "Unknown lookup type: {$type}",
            ], 404);
        }

        $items = DB::table($tableMap[$type])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name');

        return response()->json([
            'success' => true,
            'data' => $items,
        ]);
    }
}
