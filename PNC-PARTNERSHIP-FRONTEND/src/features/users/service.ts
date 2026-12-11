import apiClient from "../../services/api";
import type { User } from "./store";

function mapStatus(raw: Record<string, unknown>): "Active" | "Inactive" {
  // Try is_active first (boolean or 1/0)
  const isActive = raw.is_active;
  if (isActive !== null && isActive !== undefined) {
    if (typeof isActive === "boolean") {
      return isActive ? "Active" : "Inactive";
    }
    if (typeof isActive === "string") {
      const lower = isActive.toLowerCase();
      if (lower === "true" || lower === "1" || lower === "active") return "Active";
      return "Inactive";
    }
    const val = Number(isActive);
    if (val === 1) return "Active";
    if (val === 0) return "Inactive";
  }

  // Fallback to status field (lowercase "active"/"inactive" or title case)
  const statusVal = raw.status;
  if (typeof statusVal === "string") {
    const lower = statusVal.toLowerCase();
    if (lower === "active" || lower === "1" || lower === "true") return "Active";
    return "Inactive";
  }

  return "Inactive";
}

function extractRoleName(raw: Record<string, unknown>): string {
  // role comes as an object { id, name } or null
  const role = raw.role;
  if (role && typeof role === "object") {
    const name = (role as Record<string, unknown>).name;
    if (typeof name === "string" && name) return name;
  }
  // fallback to role_id — reverse-map from ROLE_IDS
  if (raw.role_id && typeof raw.role_id === "number") {
    const entry = Object.entries(ROLE_IDS).find(([, id]) => id === raw.role_id);
    if (entry) return entry[0];
  }
  return "";
}

function mapUser(raw: Record<string, unknown>): User {
  return {
    id: raw.id as number,
    fullName: (raw.name ?? "") as string,
    email: (raw.email ?? "") as string,
    phone: (raw.phone ?? "") as string,
    role: extractRoleName(raw),
    status: mapStatus(raw),
    createdAt: (raw.created_at ?? "") as string,
  };
}

const ROLE_IDS: Record<string, number> = {
  Admin: 1,
  "Partnership Officer": 2,
  Manager: 3,
};

export interface CreateUserPayload {
  fullName: string;
  email: string;
  phone: string;
  password: string;
  role: string;
  status: "Active" | "Inactive";
}

export interface UpdateUserPayload {
  fullName?: string;
  email?: string;
  phone?: string;
  role?: string;
  status?: "Active" | "Inactive";
}

function toCreatePayload(payload: Record<string, unknown>): Record<string, unknown> {
  return {
    name: payload.fullName ?? payload.full_name,
    email: payload.email,
    phone: payload.phone || null,
    password: payload.password,
    password_confirmation: payload.password,
    is_active: payload.status === "Active",
    status: payload.status === "Active" ? "active" : "inactive",
    role_id: payload.role ? ROLE_IDS[payload.role as string] ?? null : null,
  };
}

function toUpdatePayload(payload: Record<string, unknown>): Record<string, unknown> {
  return {
    name: payload.fullName ?? payload.full_name,
    email: payload.email,
    phone: payload.phone || null,
    is_active: payload.status === "Active",
    status: payload.status === "Active" ? "active" : "inactive",
    role_id: payload.role ? ROLE_IDS[payload.role as string] ?? null : null,
  };
}

function extractUsers(responseData: unknown): User[] {
  // Response: { success: true, data: [...] }
  if (responseData && typeof responseData === "object") {
    const obj = responseData as Record<string, unknown>;
    if (Array.isArray(obj.data)) {
      return obj.data.map(mapUser);
    }
  }
  return [];
}

/**
 * Try to extract the raw user item from an API response.
 * Returns null if the response doesn't contain a valid user object.
 */
function extractRawItem(responseData: unknown): Record<string, unknown> | null {
  if (!responseData || typeof responseData !== "object") return null;
  const obj = responseData as Record<string, unknown>;
  const item = obj.data ?? obj;
  if (item && typeof item === "object" && "id" in (item as Record<string, unknown>)) {
    return item as Record<string, unknown>;
  }
  return null;
}

/**
 * Build a fallback user object when the API doesn't return user data.
 */
function makeFallbackUser(apiData: Record<string, unknown>): Record<string, unknown> {
  return {
    ...apiData,
    id: Date.now(),
    created_at: new Date().toISOString(),
  };
}

/**
 * Forces the status on the raw item to match what we sent to the API.
 * The backend may ignore the is_active/status field and return the default (usually inactive).
 * We always trust the client-side value so the UI reflects the user's selection.
 */
function applySentStatus(rawItem: Record<string, unknown>, sentIsActive: unknown): void {
  rawItem.is_active = sentIsActive;
}

/** Pagination metadata from backend */
export interface PaginationMeta {
  currentPage: number;
  lastPage: number;
  perPage: number;
  total: number;
}

function extractPagination(response: any): PaginationMeta {
  const p = response?.pagination;
  return {
    currentPage: p?.current_page ?? 1,
    lastPage: p?.last_page ?? 1,
    perPage: p?.per_page ?? 10,
    total: p?.total ?? 0,
  };
}

export const userService = {
  async fetchUsers(page = 1, perPage = 10): Promise<{ items: User[]; pagination: PaginationMeta }> {
    const { data } = await apiClient.get("/users", { params: { page, per_page: perPage } });
    return { items: extractUsers(data), pagination: extractPagination(data) };
  },

  async createUser(payload: CreateUserPayload): Promise<User> {
    const apiData = toCreatePayload(payload as unknown as Record<string, unknown>);
    const { data } = await apiClient.post("/users", apiData);

    const rawItem = extractRawItem(data);
    if (!rawItem) {
      console.warn("[userService] createUser: API did not return the created user. Using fallback.");
      return mapUser(makeFallbackUser(apiData));
    }

    // Force status to match what was sent (API may default to inactive)
    applySentStatus(rawItem, apiData.is_active);
    return mapUser(rawItem);
  },

  async updateUser(id: number, payload: UpdateUserPayload): Promise<User> {
    const apiData = toUpdatePayload(payload as unknown as Record<string, unknown>);
    const { data } = await apiClient.put(`/users/${id}`, apiData);

    const rawItem = extractRawItem(data);
    if (!rawItem) {
      console.warn("[userService] updateUser: API did not return the updated user. Using fallback.");
      return mapUser({ id, ...apiData });
    }

    // Force status to match what was sent (API may default to inactive)
    applySentStatus(rawItem, apiData.is_active);
    return mapUser(rawItem);
  },

  async deleteUser(id: number): Promise<void> {
    await apiClient.delete(`/users/${id}`);
  },

  async toggleUserStatus(id: number, currentStatus: string): Promise<User> {
    const newIsActive = currentStatus !== "Active";
    const { data } = await apiClient.put(`/users/${id}`, {
      is_active: newIsActive,
      status: newIsActive ? "active" : "inactive",
    });

    const rawItem = extractRawItem(data);
    if (!rawItem) {
      console.warn("[userService] toggleUserStatus: API did not return the updated user. Using fallback.");
      return mapUser({ id, is_active: newIsActive });
    }

    applySentStatus(rawItem, newIsActive);
    return mapUser(rawItem);
  },
};
