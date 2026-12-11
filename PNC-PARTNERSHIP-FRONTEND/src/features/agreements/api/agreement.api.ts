import apiClient from "../../../services/api";
import type { Agreement, AgreementStatus } from "../data/agreements";
import { agreementTypes } from "../data/agreements";

function mapAgreement(raw: Record<string, unknown>): Agreement {
  return {
    id: (raw.agreement_code as string) ?? String(raw.id),
    dbId: Number(raw.id) ?? 0,
    title: (raw.title as string) ?? "",
    partnerName: (raw as Record<string, any>).partner?.partner_name ?? "",
    partner_id: (raw as any).partner?.id ?? (raw as any).partner_id ?? undefined,
    category_id: (raw as any).category?.id ?? (raw as any).category_id ?? undefined,
    responsible_user_id: (raw as any).responsible_user?.id ?? (raw as any).responsible_user_id ?? undefined,
    type: mapType(raw.agreement_type as string),
    rawType: (raw.agreement_type as string) ?? undefined,
    value: (raw as any).value ?? 0,
    startDate: (raw.start_date as string) ?? "",
    endDate: (raw.end_date as string) ?? "",
    status: mapStatus(raw.status as string),
    owner: (raw as any).created_by?.name ?? "",
    responsiblePerson: (raw as any).responsible_user?.name ?? "",
    reportingRequirements: (raw.reporting_requirement as string) ?? "",
    filePath: (raw.file_path as string) ?? "",
    fileUrl: (raw.file_url as string) ?? undefined,
    fileName: extractFileName(raw),
    description: (raw.description as string) ?? "",
    createdAt: (raw.created_at as string) ?? "",
    updatedAt: (raw.updated_at as string) ?? "",
  };
}

function extractFileName(raw: Record<string, unknown>): string | undefined {
  const attachments = (raw as any).attachments;
  if (Array.isArray(attachments) && attachments.length > 0) {
    return attachments[0].file_name;
  }
  return undefined;
}

function mapType(type: string): Agreement["type"] {
  if (!type) return 'Partnership Agreement (MoU)';
  const matched = agreementTypes.find(t => t.toLowerCase() === type.toLowerCase());
  return matched ?? 'Partnership Agreement (MoU)';
}

function mapStatus(status: string): AgreementStatus {
  const map: Record<string, AgreementStatus> = {
    draft: "Draft",
    active: "Active",
    inactive: "Inactive",
    expired: "Expired",
    expiring: "Expiring",
    renewed: "Renewed",
    terminated: "Terminated",
  };
  return (map[status?.toLowerCase()] ?? "Draft") as AgreementStatus;
}

export interface AgreementFilters {
  search: string;
  status: string;
  type: string;
}

function extractItems(response: any): any[] {
  let items = response?.data ?? [];
  if (!Array.isArray(items) && items?.data && Array.isArray(items.data)) {
    items = items.data;
  }
  if (!Array.isArray(items)) return [];
  return items;
}

function buildFormData(data: Record<string, any>): FormData {
  const fd = new FormData();
  const fields: Record<string, string> = {
    title: data.title,
    agreement_type: data.agreement_type,
    start_date: data.start_date,
    end_date: data.end_date,
    description: data.description,
    reporting_requirement: data.reporting_requirement,
  };
  for (const [key, val] of Object.entries(fields)) {
    if (val !== undefined && val !== null && val !== '') {
      fd.append(key, String(val));
    }
  }
  if (data.partner_id) fd.append('partner_id', String(data.partner_id));
  if (data.category_id) fd.append('category_id', String(data.category_id));
  if (data.responsible_user_id) fd.append('responsible_user_id', String(data.responsible_user_id));
  if (data.status) fd.append('status', String(data.status));
  if (data.file instanceof File) {
    fd.append('file', data.file, data.file.name);
  }
  return fd;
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
    perPage: p?.per_page ?? 15,
    total: p?.total ?? 0,
  };
}

export const agreementApi = {
  async getAll(page = 1, perPage = 15): Promise<{ items: Agreement[]; pagination: PaginationMeta }> {
    const { data: response } = await apiClient.get("/agreements", { params: { page, per_page: perPage } });
    return { items: extractItems(response).map(mapAgreement), pagination: extractPagination(response) };
  },

  async getById(dbId: number): Promise<Agreement | undefined> {
    try {
      const { data: response } = await apiClient.get(`/agreements/${dbId}`);
      const raw = response?.data ?? {};
      if (!raw || !raw.id) return undefined;
      return mapAgreement(raw);
    } catch {
      return undefined;
    }
  },

  async create(data: Record<string, any>): Promise<Agreement> {
    const hasFile = data.file instanceof File;

    if (hasFile) {
      const { data: response } = await apiClient.post("/agreements", buildFormData(data));
      return mapAgreement(response?.data ?? {});
    }

    const payload: Record<string, unknown> = {
      title: data.title,
      partner_id: Number(data.partner_id),
      category_id: Number(data.category_id),
      start_date: data.start_date,
      responsible_user_id: Number(data.responsible_user_id),
    };
    if (data.agreement_type) payload.agreement_type = data.agreement_type;
    if (data.end_date) payload.end_date = data.end_date;
    if (data.description) payload.description = data.description;
    if (data.reporting_requirement) payload.reporting_requirement = data.reporting_requirement;
    if (data.status) payload.status = data.status;

    const { data: response } = await apiClient.post("/agreements", payload);
    return mapAgreement(response?.data ?? {});
  },

  async update(dbId: number, data: Record<string, any>): Promise<Agreement | undefined> {
    if (data.file instanceof File) {
      const fd = buildFormData(data);
      fd.append('_method', 'PUT');
      const { data: response } = await apiClient.post(`/agreements/${dbId}`, fd);
      return response?.data ? mapAgreement(response.data) : undefined;
    }

    const payload: Record<string, unknown> = {
      title: data.title,
      partner_id: Number(data.partner_id),
      category_id: Number(data.category_id),
      responsible_user_id: Number(data.responsible_user_id),
      start_date: data.start_date,
    };
    if (data.agreement_type) payload.agreement_type = data.agreement_type;
    if (data.end_date) payload.end_date = data.end_date;
    if (data.description) payload.description = data.description;
    if (data.reporting_requirement) payload.reporting_requirement = data.reporting_requirement;
    if (data.status) payload.status = data.status;

    const { data: response } = await apiClient.put(`/agreements/${dbId}`, payload);
    return response?.data ? mapAgreement(response.data) : undefined;
  },

  async updateStatus(dbId: number, status: AgreementStatus): Promise<Agreement | undefined> {
    const { data: response } = await apiClient.patch(`/agreements/${dbId}/status`, { status });
    return response?.data ? mapAgreement(response.data) : undefined;
  },

  async remove(dbId: number): Promise<boolean> {
    try {
      await apiClient.delete(`/agreements/${dbId}`);
      return true;
    } catch {
      return false;
    }
  },
};
