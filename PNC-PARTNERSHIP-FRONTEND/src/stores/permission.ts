import { defineStore } from "pinia";
import { ref, computed } from "vue";

/**
 * Centralized permission store for the RBAC system.
 *
 * Permissions use the `module.action` naming convention:
 * - partner.create, partner.view, partner.update, partner.delete
 * - agreement.create, agreement.view, agreement.update, agreement.delete
 * - user.create, user.view, user.update, user.delete
 * - role.view, role.create, role.update, role.delete, role.assign
 *
 * Backward compatibility: if a permission is not found in the new format,
 * the store automatically checks for the old format equivalent.
 */
/** Restore permissions/roles from localStorage (fast — no API call needed) */
function loadFromStorage(): { perms: string[]; roles: string[] } {
  try {
    const rawPerms = localStorage.getItem("auth_permissions");
    const rawRoles = localStorage.getItem("auth_roles");
    return {
      perms: rawPerms ? JSON.parse(rawPerms) : [],
      roles: rawRoles ? JSON.parse(rawRoles) : [],
    };
  } catch {
    return { perms: [], roles: [] };
  }
}

const stored = loadFromStorage();

export const usePermissionStore = defineStore("permission", () => {
  const permissions = ref<string[]>(stored.perms);
  const roles = ref<string[]>(stored.roles);

  /**
   * Maps new format (module.action) to old format (action-module or verb-noun).
   * Used for backward compatibility while the backend is being migrated.
   */
  const legacyPermissionMap: Record<string, string> = {
    // Dashboard
    "dashboard.admin": "admin-dashboard",
    "dashboard.partnership": "partnership-dashboard",
    "dashboard.executive": "executive-dashboard",
    // Partner
    "partner.view": "view-partners",
    "partner.create": "register-partner",
    "partner.update": "edit-partner",
    "partner.delete": "delete-partner",
    // Agreement
    "agreement.view": "view-agreements",
    "agreement.create": "create-agreement",
    "agreement.update": "edit-agreement",
    "agreement.delete": "delete-agreement",
    "agreement.download": "view-agreement-documents",
    // Contact
    "contact.view": "view-contacts",
    "contact.create": "add-contact",
    "contact.update": "edit-contact",
    "contact.delete": "delete-contact",
    // Activity
    "activity.view": "view-activities",
    "activity.create": "create-activities",
    "activity.update": "edit-activities",
    "activity.delete": "delete-activities",
    // User
    "user.view": "view-users",
    "user.create": "create-users",
    "user.update": "edit-users",
    "user.delete": "delete-users",
    // Role
    "role.view": "view-roles",
    "role.create": "create-roles",
    "role.update": "edit-roles",
    "role.delete": "delete-roles",
    "role.assign": "assign-permissions",
    // Category
    "category.manage": "manage-categories",
    // Analytics
    "analytics.view": "view-analytics",
    "report.view": "view-reports",
    "analytics.statistics": "partnership-statistics",
  };

  const hasAnyPermissions = computed(() => permissions.value.length > 0);
  const hasAnyRoles = computed(() => roles.value.length > 0);

  function isAdminUser(): boolean {
    return roles.value.includes('Admin') || roles.value.includes('Administrator');
  }

  /**
   * Check if the user has a specific permission.
   * Admin users bypass all permission checks and always return true.
   * Checks both the new format AND the old format for backward compatibility.
   * @example hasPermission("partner.create") — also checks "register-partner"
   */
  function hasPermission(perm: string): boolean {
    if (isAdminUser()) return true;
    // Direct check (new format)
    if (permissions.value.includes(perm)) return true;
    // Fallback to old format
    const legacy = legacyPermissionMap[perm];
    if (legacy && permissions.value.includes(legacy)) return true;
    return false;
  }

  /**
   * Check if the user has ANY of the given permissions.
   * @example hasAnyPermission(["partner.create", "partner.update"])
   */
  function hasAnyPermission(perms: string[]): boolean {
    if (!perms || perms.length === 0) return true;
    return perms.some((p) => hasPermission(p));
  }

  /**
   * Check if the user has ALL of the given permissions.
   * @example hasAllPermissions(["partner.view", "partner.create"])
   */
  function hasAllPermissions(perms: string[]): boolean {
    if (!perms || perms.length === 0) return true;
    return perms.every((p) => hasPermission(p));
  }

  /**
   * Check if the user has a specific role.
   */
  function hasRole(role: string): boolean {
    return roles.value.includes(role);
  }

  /**
   * Sync permissions and roles from an external source (e.g., auth store or API response).
   */
  function syncPermissions(newPermissions: string[], newRoles: string[]): void {
    permissions.value = Array.isArray(newPermissions) ? newPermissions : [];
    roles.value = Array.isArray(newRoles) ? newRoles : [];
  }

  /**
   * Clear all permissions and roles (e.g., on logout).
   */
  function clear(): void {
    permissions.value = [];
    roles.value = [];
  }

  return {
    permissions,
    roles,
    hasAnyPermissions,
    hasAnyRoles,
    hasPermission,
    hasAnyPermission,
    hasAllPermissions,
    hasRole,
    syncPermissions,
    clear,
  };
});
