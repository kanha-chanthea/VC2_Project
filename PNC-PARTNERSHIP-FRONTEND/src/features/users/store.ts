import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { userService, type CreateUserPayload, type UpdateUserPayload } from "./service";
import type { ApiError } from "../../services/types";

export interface User {
  id: number;
  fullName: string;
  email: string;
  phone: string;
  role: string;
  status: "Active" | "Inactive";
  createdAt: string;
}

export const useUsersStore = defineStore("users", () => {
  const users = ref<User[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);

  const activeUsers = computed(() =>
    users.value.filter((u) => u.status === "Active")
  );

  const inactiveUsers = computed(() =>
    users.value.filter((u) => u.status === "Inactive")
  );

  const pagination = ref({
    currentPage: 1,
    perPage: 10,
    total: 0,
    lastPage: 1,
  });

  async function fetchUsers(page = 1) {
    loading.value = true;
    error.value = null;
    try {
      const result = await userService.fetchUsers(page, pagination.value.perPage);
      users.value = result.items;
      pagination.value = {
        currentPage: result.pagination.currentPage,
        perPage: result.pagination.perPage,
        total: result.pagination.total,
        lastPage: result.pagination.lastPage,
      };
    } catch (err: unknown) {
      const message =
        err instanceof Error
          ? err.message
          : (err as ApiError).message || "Failed to load users. Please check your connection.";
      error.value = message;
      console.error("Failed to fetch users:", err);
    } finally {
      loading.value = false;
    }
  }

  async function addUser(payload: CreateUserPayload) {
    error.value = null;
    try {
      const created = await userService.createUser(payload);
      users.value.unshift(created);
      return created;
    } catch (err: unknown) {
      const message =
        err instanceof Error
          ? err.message
          : (err as ApiError).message || "Failed to create user. Please try again.";
      error.value = message;
      throw err;
    }
  }

  async function deleteUser(id: number) {
    error.value = null;
    try {
      await userService.deleteUser(id);
      const index = users.value.findIndex((u) => u.id === id);
      if (index !== -1) {
        users.value.splice(index, 1);
      }
    } catch (err: unknown) {
      const message =
        err instanceof Error
          ? err.message
          : (err as ApiError).message || "Failed to delete user. Please try again.";
      error.value = message;
      throw err;
    }
  }

  async function updateUser(id: number, payload: UpdateUserPayload) {
    error.value = null;
    try {
      const updated = await userService.updateUser(id, payload);
      const index = users.value.findIndex((u) => u.id === id);
      if (index !== -1) {
        users.value[index] = updated;
      }
      return updated;
    } catch (err: unknown) {
      const message =
        err instanceof Error
          ? err.message
          : (err as ApiError).message || "Failed to update user. Please try again.";
      error.value = message;
      throw err;
    }
  }

  async function toggleStatus(id: number) {
    const user = users.value.find((u) => u.id === id);
    if (!user) return;
    try {
      const updated = await userService.toggleUserStatus(id, user.status);
      const index = users.value.findIndex((u) => u.id === id);
      if (index !== -1) {
        users.value[index] = updated;
      }
    } catch (err: unknown) {
      const message =
        err instanceof Error
          ? err.message
          : (err as ApiError).message || "Failed to update user status. Please try again.";
      error.value = message;
      throw err;
    }
  }

  function clearError() {
    error.value = null;
  }

  function setPage(page: number): void {
    if (page >= 1 && page <= pagination.value.lastPage) {
      pagination.value.currentPage = page;
      fetchUsers(page);
    }
  }

  return {
    users,
    loading,
    error,
    pagination,
    activeUsers,
    inactiveUsers,
    fetchUsers,
    addUser,
    updateUser,
    deleteUser,
    toggleStatus,
    clearError,
    setPage,
  };
});
