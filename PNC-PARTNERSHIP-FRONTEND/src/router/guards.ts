import type { RouteLocationNormalized } from "vue-router";

function hasRequiredRole(requiredRoles: string[], userRoles: string[]): boolean {
  if (!requiredRoles || requiredRoles.length === 0) return true;
  return requiredRoles.some((role) => userRoles.includes(role));
}

function hasRequiredPermission(
  requiredPermissions: string[],
  userPermissions: string[],
): boolean {
  if (!requiredPermissions || requiredPermissions.length === 0) return true;
  return requiredPermissions.some((perm) => userPermissions.includes(perm));
}

export function authGuard(
  to: RouteLocationNormalized,
): boolean | { path: string } {
  const requiresAuth = to.meta.requiresAuth;
  if (requiresAuth === false) return true;

  const token = localStorage.getItem("auth_token");
  if (!token) {
    return { path: "/login" };
  }

  return true;
}
