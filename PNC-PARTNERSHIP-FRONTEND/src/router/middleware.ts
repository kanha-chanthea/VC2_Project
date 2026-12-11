import type { Router } from "vue-router";
import { useAuthStore } from "../stores/auth";
import { usePermissionStore } from "../stores/permission";

/**
 * Sets up global navigation guards for authentication and permissions.
 *
 * - Routes with meta.permissions → require at least one matching permission (module.action format)
 * - Routes with meta.roles → require at least one matching role
 * - Public routes (requiresAuth: false) → redirect to /dashboard if already authenticated
 */
const PERMISSION_REFRESH_INTERVAL = 60_000; // 1 minute
let lastPermissionRefresh = 0;

export function setupAuthGuard(router: Router): void {
  router.beforeEach(async (to, _from, next) => {
    const authStore = useAuthStore();
    const permissionStore = usePermissionStore();

    // Silently refresh permissions from the server (throttled)
    const now = Date.now();
    if (authStore.isAuthenticated && now - lastPermissionRefresh > PERMISSION_REFRESH_INTERVAL) {
      lastPermissionRefresh = now;
      authStore.checkAuth().catch(() => {/* ignore - guard handles auth check below */});
    }

    const requiresAuth = to.meta.requiresAuth;
    const needsAuth = requiresAuth !== false;

    if (!authStore.isAuthenticated && needsAuth) {
      next({ name: "Login" });
      return;
    }

    // If user is already authenticated and tries to access a public-only route, redirect to dashboard
    if (authStore.isAuthenticated && requiresAuth === false) {
      next({ name: "Dashboard" });
      return;
    }

    // Permission check: route requires specific permissions
    const requiredPermissions = to.meta.permissions as string[] | undefined;
    if (requiredPermissions && requiredPermissions.length > 0) {
      const hasAccess = requiredPermissions.some((perm) =>
        permissionStore.hasPermission(perm)
      );
      if (!hasAccess) {
        next({ name: "Dashboard" });
        return;
      }
    }

    // Role check: route requires specific roles
    const requiredRoles = to.meta.roles as string[] | undefined;
    if (requiredRoles && requiredRoles.length > 0) {
      const hasRole = requiredRoles.some((role) =>
        permissionStore.hasRole(role)
      );
      if (!hasRole) {
        next({ name: "Dashboard" });
        return;
      }
    }

    next();
  });
}
