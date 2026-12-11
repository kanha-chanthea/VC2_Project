import apiClient from "../../services/api";

export interface RoleData {
  id: number;
  name: string;
  guard_name?: string;
  permissions?: PermissionData[];
  created_at?: string;
  updated_at?: string;
}

export interface PermissionData {
  id: number;
  name: string;
  display_name: string;
  group: string;
}

export interface GroupedPermissions {
  [group: string]: PermissionData[];
}

function mapRole(raw: Record<string, unknown>): RoleData {
  const permissions = raw.permissions;
  return {
    id: raw.id as number,
    name: raw.name as string,
    guard_name: raw.guard_name as string | undefined,
    permissions: Array.isArray(permissions)
      ? permissions.map((p: Record<string, unknown>) => ({
          id: p.id as number,
          name: p.name as string,
          display_name: p.display_name as string,
          group: p.group as string,
        }))
      : [],
    created_at: raw.created_at as string | undefined,
    updated_at: raw.updated_at as string | undefined,
  };
}

function extractRoles(responseData: unknown): RoleData[] {
  if (responseData && typeof responseData === "object") {
    const obj = responseData as Record<string, unknown>;
    if (Array.isArray(obj.data)) {
      return obj.data.map(mapRole);
    }
  }
  return [];
}

function extractRole(responseData: unknown): RoleData | null {
  if (responseData && typeof responseData === "object") {
    const obj = responseData as Record<string, unknown>;
    const item = obj.data ?? obj;
    if (item && typeof item === "object" && "id" in (item as Record<string, unknown>)) {
      return mapRole(item as Record<string, unknown>);
    }
  }
  return null;
}

function extractPermissions(responseData: unknown): GroupedPermissions {
  if (responseData && typeof responseData === "object") {
    const obj = responseData as Record<string, unknown>;
    const data = obj.data ?? obj;
    if (data && typeof data === "object") {
      return data as GroupedPermissions;
    }
  }
  return {};
}

export const roleService = {
  async fetchRoles(): Promise<RoleData[]> {
    const { data } = await apiClient.get("/roles");
    return extractRoles(data);
  },

  async fetchRole(id: number): Promise<RoleData | null> {
    const { data } = await apiClient.get(`/roles/${id}`);
    return extractRole(data);
  },

  async createRole(name: string, permissions: string[] = []): Promise<RoleData | null> {
    const { data } = await apiClient.post("/roles", { name, permissions });
    return extractRole(data);
  },

  async updateRole(id: number, payload: { name?: string; permissions?: string[] }): Promise<RoleData | null> {
    const { data } = await apiClient.put(`/roles/${id}`, payload);
    return extractRole(data);
  },

  async deleteRole(id: number): Promise<void> {
    await apiClient.delete(`/roles/${id}`);
  },

  async syncPermissions(id: number, permissions: string[]): Promise<RoleData | null> {
    const { data } = await apiClient.post(`/roles/${id}/sync-permissions`, { permissions });
    return extractRole(data);
  },

  async fetchPermissions(): Promise<GroupedPermissions> {
    const { data } = await apiClient.get("/permissions");
    return extractPermissions(data);
  },
};
