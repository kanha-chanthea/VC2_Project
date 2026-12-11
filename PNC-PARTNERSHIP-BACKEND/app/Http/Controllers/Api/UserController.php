<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role as SpatieRole;

class UserController extends Controller
{
    /**
     * Display a paginated list of all users.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $users = User::with('role')->paginate(10);

        return $this->respondWithPagination($users, 'Users retrieved successfully.');
    }

    /**
     * Display a single user's profile by ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $user = User::with('role')->find($id);

        if (! $user) {
            return $this->respondNotFound('User not found.');
        }

        return $this->respondOk($user, 'User profile retrieved successfully.');
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'confirmed|required|string|min:8',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|string|max:255',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'boolean',
        ]);

        $user = User::create($validated);

        // Sync Spatie's role assignment (model_has_roles pivot table)
        if (!empty($validated['role_id'])) {
            $spatieRole = SpatieRole::findById($validated['role_id'], 'web');
            if ($spatieRole) {
                $user->syncRoles([$spatieRole->name]);
            }
        }

        $user->load('role');

        return $this->respondCreated('User created successfully.', $user);
    }

    /**
     * Update the specified user's details.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->respondNotFound('User not found.');
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => ['sometimes', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'sometimes|nullable|string|min:8',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|string|max:255',
            'role_id' => 'sometimes|exists:roles,id',
            'is_active' => 'boolean',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        // Sync Spatie's role assignment when role_id changes
        if (isset($validated['role_id'])) {
            $spatieRole = SpatieRole::findById($validated['role_id'], 'web');
            if ($spatieRole) {
                $user->syncRoles([$spatieRole->name]);
            } else {
                // Role not found — clear Spatie roles
                $user->syncRoles([]);
            }
        }

        $user->load('role');

        return $this->respondOk($user, 'User updated successfully.');
    }

    /**
     * Remove (delete) the specified user from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $user = User::withoutGlobalScope('not_deleted')->find($id);

        if (! $user) {
            return $this->respondNotFound('User not found.');
        }

        if ($user->is_deleted) {
            return $this->respondNotFound('User not found.');
        }

        $user->update(['is_deleted' => true]);

        return $this->respondSuccess('User deleted successfully.');
    }

    /**
     * Activate a user by setting is_active to true.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function activate($id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->respondNotFound('User not found.');
        }

        $user->update(['is_active' => true]);

        return $this->respondOk($user->load('role'), 'User activated successfully.');
    }

    /**
     * Deactivate a user by setting is_active to false.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deactivate($id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->respondNotFound('User not found.');
        }

        $user->update(['is_active' => false]);

        return $this->respondOk($user->load('role'), 'User deactivated successfully.');
    }

    /**
     * Assign a new role to the specified user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function assignRole(Request $request, $id)
    {
        $user = User::find($id);

        if (! $user) {
            return $this->respondNotFound('User not found.');
        }

        $validated = $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->update(['role_id' => $validated['role_id']]);

        // Sync Spatie's role assignment
        $spatieRole = SpatieRole::findById($validated['role_id'], 'web');
        if ($spatieRole) {
            $user->syncRoles([$spatieRole->name]);
        } else {
            $user->syncRoles([]);
        }

        $user->load('role');

        return $this->respondOk($user, 'User role assigned successfully.');
    }

    /**
     * Search users by name, email, or phone using the 'q' query parameter.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (! $query) {
            return $this->respondBadRequest('Search query parameter (q) is required.');
        }

        $users = User::with('role')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->paginate(10);

        return $this->respondWithPagination($users, 'Search results retrieved successfully.');
    }

    /**
     * Filter users by role_id, is_active, email_verified status, or date range.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        $query = User::with('role');

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('email_verified')) {
            if (filter_var($request->email_verified, FILTER_VALIDATE_BOOLEAN)) {
                $query->whereNotNull('email_verified_at');
            } else {
                $query->whereNull('email_verified_at');
            }
        }

        if ($request->filled('created_from')) {
            $query->whereDate('created_at', '>=', $request->created_from);
        }

        if ($request->filled('created_to')) {
            $query->whereDate('created_at', '<=', $request->created_to);
        }

        $users = $query->paginate(10);

        return $this->respondWithPagination($users, 'Filtered users retrieved successfully.');
    }
}
