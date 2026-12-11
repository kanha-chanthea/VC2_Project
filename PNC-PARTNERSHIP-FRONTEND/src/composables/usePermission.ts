import { computed } from "vue";
import { usePermissionStore } from "../stores/permission";

/**
 * Composable for checking user permissions and roles.
 * Uses the `module.action` permission naming convention.
 *
 * @example
 * ```ts
 * const { can, isAdmin, isManager } = usePermission();
 *
 * if (can("partner.create")) { ... }
 * if (can.any(["partner.view", "partner.create"])) { ... }
 * if (can.all(["agreement.view", "agreement.download"])) { ... }
 * ```
 */
export function usePermission() {
  const permissionStore = usePermissionStore();

  function can(permission: string): boolean {
    return permissionStore.hasPermission(permission);
  }

  can.any = function (permissions: string[]): boolean {
    return permissionStore.hasAnyPermission(permissions);
  };

  can.all = function (permissions: string[]): boolean {
    return permissionStore.hasAllPermissions(permissions);
  };

  const isAdmin = computed(() => permissionStore.hasRole("Admin") || permissionStore.hasRole("Administrator"));
  const isManager = computed(() => permissionStore.hasRole("Manager"));
  const isOfficer = computed(() => permissionStore.hasRole("Partnership Officer"));

  return {
    can,
    isAdmin,
    isManager,
    isOfficer,
    permissions: computed(() => permissionStore.permissions),
    roles: computed(() => permissionStore.roles),
  };
}
