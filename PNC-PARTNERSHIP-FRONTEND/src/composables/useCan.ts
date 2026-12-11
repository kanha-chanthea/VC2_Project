import { usePermission } from "./usePermission";

/**
 * @deprecated Use `usePermission()` composable instead.
 * The new composable uses `module.action` permission naming convention.
 *
 * Old: useCan() -> can('edit-users')
 * New: usePermission() -> can('user.update')
 *
 * This wrapper provides backward compatibility during migration.
 */
export function useCan() {
  const { can, isAdmin, isManager, isOfficer, permissions, roles } = usePermission();

  return {
    can,
    isAdmin,
    isManager,
    isOfficer,
    permissions,
    roles,
  };
}
