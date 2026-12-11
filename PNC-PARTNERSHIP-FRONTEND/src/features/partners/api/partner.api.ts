import apiClient, { API_URL } from "../../../services/api";
import type { Partner } from "../data/partners";

function mapPartner(raw: Record<string, unknown>): Partner {
  const dbId = Number(raw.id) || 0;
  const logoPath = (raw.logo_path as string) || undefined;
  const updatedAt = (raw.updated_at as string) || '';
  const cacheBuster = updatedAt ? `?t=${encodeURIComponent(updatedAt)}` : '';
  const avatarUrl = dbId && logoPath ? `${API_URL}/partners/${dbId}/logo${cacheBuster}` : undefined;

  return {
    name: (raw.partner_name as string) ?? "",
    id: String(raw.id),
    dbId,
    sector: (raw.organization_type as string) ?? (raw.partnership_type as string) ?? "",
    industry: (raw.industry as string) ?? "",
    status: mapStatus((raw.effective_status as string) ?? (raw.status as string)),
    email: (raw.email as string) || undefined,
    phone: (raw.phone as string) || undefined,
    website: (raw.website as string) || undefined,
    address: (raw.address as string) || undefined,
    description: (raw.description as string) || undefined,
    contact_person: (raw.contact_person as string) || undefined,
    start_date: (raw.start_date as string) || undefined,
    end_date: (raw.end_date as string) || undefined,
    partnership_type: (raw.partnership_type as string) || undefined,
    logoPath,
    avatarUrl,
  };
}

function mapStatus(status: string): string {
  const map: Record<string, string> = {
    active: "Active",
    inactive: "Inactive",
    expiring: "Expiring",
    expired: "Expired",
    lead: "Expiring",
    churned: "Expired",
  };
  return map[status?.toLowerCase()] ?? "Active";
}

export interface CreatePartnerPayload {
  partner_name: string;
  industry: string;
  organization_type: string;
  partnership_type: string;
  email: string;
  phone: string;
  website: string;
  address: string;
  description?: string;
  contact_person?: string;
  status: string;
  start_date?: string;
  end_date?: string;
  logoFile?: File | null;
}

function buildPartnerFormData(payload: Record<string, any>, method?: "PUT"): FormData {
  const formData = new FormData();
  if (method) formData.append("_method", method);

  for (const [key, value] of Object.entries(payload)) {
    if (key === "logoFile") {
      if (value instanceof File) {
        formData.append("logo", value);
      }
      continue;
    }

    if (value !== undefined && value !== null && value !== "") {
      formData.append(key, String(value));
    }
  }

  return formData;
}

function extractItems(response: any): any[] {
  let items = response?.data ?? [];
  // Handle nested data: { data: { data: [...], meta: ... } }
  if (!Array.isArray(items) && items?.data && Array.isArray(items.data)) {
    items = items.data;
  }
  if (!Array.isArray(items)) {
    return [];
  }
  return items;
}

export interface PaginatedResult<T> {
  items: T[];
  pagination: {
    currentPage: number;
    lastPage: number;
    perPage: number;
    total: number;
  };
}

function extractPagination(response: any): PaginatedResult<never>['pagination'] {
  const p = response?.pagination;
  return {
    currentPage: p?.current_page ?? 1,
    lastPage: p?.last_page ?? 1,
    perPage: p?.per_page ?? 10,
    total: p?.total ?? 0,
  };
}

export const partnerApi = {
  async getAll(page = 1, perPage = 50): Promise<{ items: Partner[]; pagination: PaginatedResult<never>['pagination'] }> {
    const { data: response } = await apiClient.get("/partners", { params: { page, per_page: perPage } });
    return { items: extractItems(response).map(mapPartner), pagination: extractPagination(response) };
  },

  async getById(dbId: number): Promise<Partner | undefined> {
    try {
      const { data: response } = await apiClient.get(`/partners/${dbId}`);
      const items = extractItems(response);
      const raw = items?.[0] ?? response?.data ?? {};
      if (!raw || !raw.id) return undefined;
      return mapPartner(raw);
    } catch {
      return undefined;
    }
  },

  async create(payload: CreatePartnerPayload): Promise<Partner> {
    const { data: response } = await apiClient.post("/partners", buildPartnerFormData(payload));
    return mapPartner(response?.data ?? {});
  },

  async update(dbId: number, payload: Partial<CreatePartnerPayload>): Promise<Partner> {
    const { data: response } = await apiClient.post(`/partners/${dbId}`, buildPartnerFormData(payload, "PUT"));
    return mapPartner(response?.data ?? {});
  },

  async updateStatus(dbId: number, status: string): Promise<Partner> {
    const { data: response } = await apiClient.patch(`/partners/${dbId}/status`, { status });
    return mapPartner(response?.data ?? {});
  },

  async remove(dbId: number): Promise<boolean> {
    try {
      await apiClient.delete(`/partners/${dbId}`);
      return true;
    } catch {
      return false;
    }
  },
};
