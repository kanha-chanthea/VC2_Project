import { computed } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

export function useAuth() {
  const authStore = useAuthStore();
  const router = useRouter();

  const isLoggedIn = computed(() => authStore.isAuthenticated);

  function requireAuth(): boolean {
    if (!isLoggedIn.value) {
      router.push({ name: "Login" });
      return false;
    }
    return true;
  }

  async function logout(): Promise<void> {
    authStore.logout();
    router.push({ name: "Login" });
  }

  return {
    user: authStore.user,
    token: authStore.token,
    loading: authStore.loading,
    error: authStore.error,
    isLoggedIn,
    login: authStore.login,
    logout,
    requireAuth,
    clearError: authStore.clearError,
  };
}
