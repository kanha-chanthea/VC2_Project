<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display all permissions grouped by their group name.
     */
    public function index(): JsonResponse
    {
        $permissions = Permission::all();

        $grouped = $permissions->groupBy('group')->map(function ($group) {
            return $group->map(function ($permission) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'display_name' => $permission->display_name,
                    'group' => $permission->group,
                ];
            })->values();
        });

        return $this->respondOk($grouped, 'Permissions retrieved successfully.');
    }

    /**
     * Display all permissions as a flat list.
     */
    public function listAll(): JsonResponse
    {
        $permissions = Permission::all(['id', 'name', 'display_name', 'group']);

        return $this->respondOk($permissions, 'All permissions retrieved successfully.');
    }
}
