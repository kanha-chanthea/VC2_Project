<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a paginated list of roles with their permissions.
     */
    public function index(): JsonResponse
    {
        $roles = Role::with('permissions')->where('is_deleted', false)->paginate(20);

        return $this->respondWithPagination($roles, 'Roles retrieved successfully.');
    }

    /**
     * Display a single role with its permissions.
     */
    public function show($id): JsonResponse
    {
        $role = Role::with('permissions')->where('is_deleted', false)->find($id);

        if (! $role) {
            return $this->respondNotFound('Role not found.');
        }

        return $this->respondOk($role, 'Role retrieved successfully.');
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);

        if (! empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        $role->load('permissions');

        return $this->respondCreated('Role created successfully.', $role);
    }

    /**
     * Update the specified role (name and/or permissions).
     */
    public function update(Request $request, $id): JsonResponse
    {
        $role = Role::where('is_deleted', false)->find($id);

        if (! $role) {
            return $this->respondNotFound('Role not found.');
        }

        $validated = $request->validate([
            'name' => "sometimes|string|max:255|unique:roles,name,{$id}",
            'permissions' => 'sometimes|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        if (isset($validated['name'])) {
            $role->name = $validated['name'];
            $role->save();
        }

        if (isset($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        $role->load('permissions');

        return $this->respondOk($role, 'Role updated successfully.');
    }

    /**
     * Remove the specified role.
     */
    public function destroy($id): JsonResponse
    {
        $role = Role::where('is_deleted', false)->find($id);

        if (! $role) {
            return $this->respondNotFound('Role not found.');
        }

        // Prevent deletion of default roles
        $defaultRoles = ['Admin', 'Partnership Officer', 'Manager'];
        if (in_array($role->name, $defaultRoles)) {
            return $this->respondForbidden('Default system roles cannot be deleted.');
        }

        $role->update(['is_deleted' => true]);

        return $this->respondSuccess('Role deleted successfully.');
    }

    /**
     * Sync permissions for a role.
     */
    public function syncPermissions(Request $request, $id): JsonResponse
    {
        $role = Role::where('is_deleted', false)->find($id);

        if (! $role) {
            return $this->respondNotFound('Role not found.');
        }

        $validated = $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->syncPermissions($validated['permissions']);
        $role->load('permissions');

        return $this->respondOk($role, 'Permissions synced successfully.');
    }
}
