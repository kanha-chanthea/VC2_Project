import { defineStore } from "pinia";
import { ref, computed } from "vue";
import apiClient from "../services/api";
import { usePermissionStore } from "./permission";
import type { LoginRequest, ApiError } from "../services/types";

const TOKEN_KEY = "auth_token";
const USER_KEY = "auth_user";

export interface User {
  id: number;
  email: string;
  name: string;
  [key: string]: unknown;
}

export const useAuthStore = defineStore("auth", () => {
  const token = ref<string | null>(localStorage.getItem(TOKEN_KEY));
  const user = ref<User | null>(loadUser());
  const loading = ref(false);
  const checkingAuth = ref(true);
  const error = ref<string | null>(null);
  const sessionExpired = ref(false);

  const isAuthenticated = computed(() => !!token.value && !!user.value);

  function loadUser(): User | null {
    try {
      const raw = localStorage.getItem(USER_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch {
      return null;
    }
  }

  function savePermissions(perms: string[], roles: string[]): void {
    const permissionStore = usePermissionStore();
    permissionStore.syncPermissions(perms, roles);
    localStorage.setItem("auth_permissions", JSON.stringify(perms));
    localStorage.setItem("auth_roles", JSON.stringify(roles));
  }

  function clearPermissions(): void {
    const permissionStore = usePermissionStore();
    permissionStore.clear();
    localStorage.removeItem("auth_permissions");
    localStorage.removeItem("auth_roles");
  }

  async function checkAuth(): Promise<void> {
    checkingAuth.value = true;
    if (!token.value) {
      checkingAuth.value = false;
      return;
    }
    try {
      const { data } = await apiClient.get("/me");
      const responseData = data?.data ?? {};
      const responseUser: User | undefined = responseData?.user ?? data?.user;
      const perms: unknown = responseData?.permissions ?? data?.permissions ?? [];
      const userRoles: unknown = responseData?.roles ?? data?.roles ?? [];
      const safePerms = Array.isArray(perms) ? perms : [];
      const safeRoles = Array.isArray(userRoles) ? userRoles : [];
      // Only overwrite permissions if the server actually returned them
      // Prevents empty /me responses from clearing user permissions
      if (safePerms.length > 0 || safeRoles.length > 0) {
        savePermissions(safePerms, safeRoles);
      }
      // Refresh user data (including avatar_url) from the server
      if (responseUser) {
        user.value = responseUser;
        localStorage.setItem(USER_KEY, JSON.stringify(responseUser));
      }
    } catch {
      token.value = null;
      user.value = null;
      clearPermissions();
      localStorage.removeItem(TOKEN_KEY);
      localStorage.removeItem(USER_KEY);
    } finally {
      checkingAuth.value = false;
    }
  }

  async function login(credentials: LoginRequest): Promise<boolean> {
    loading.value = true;
    error.value = null;
    sessionExpired.value = false;

    try {
      const { data } = await apiClient.post("/login", credentials);

      const responseData = data?.data ?? {};
      const responseToken: string | undefined = data?.token ?? responseData?.token;
      const responseUser: User | undefined = responseData?.user ?? data?.user;
      const responsePermissions: string[] = responseData?.permissions ?? data?.permissions ?? [];
      const responseRoles: string[] = responseData?.roles ?? data?.roles ?? [];

      if (!responseToken || !responseUser) {
        throw new Error("Invalid login response format");
      }

      token.value = responseToken;
      user.value = responseUser;
      savePermissions(
        Array.isArray(responsePermissions) ? responsePermissions : [],
        Array.isArray(responseRoles) ? responseRoles : []
      );

      localStorage.setItem(TOKEN_KEY, responseToken);
      localStorage.setItem(USER_KEY, JSON.stringify(responseUser));

      return true;
    } catch (err) {
      const apiErr = err as ApiError;
      error.value = apiErr.message || "Login failed. Please try again.";
      return false;
    } finally {
      loading.value = false;
    }
  }

  function logout(): void {
    token.value = null;
    user.value = null;
    clearPermissions();
    error.value = null;
    sessionExpired.value = false;
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
  }

  function clearError(): void {
    error.value = null;
  }

  return {
    token,
    user,
    loading,
    checkingAuth,
    error,
    sessionExpired,
    isAuthenticated,
    checkAuth,
    login,
    logout,
    clearError,
  };
});
