import apiClient from "../../../services/api";
import type { AgreementCategory } from "../data/agreements";

function mapCategory(raw: Record<string, unknown>): AgreementCategory {
  return {
    id: Number(raw.id) ?? 0,
    name: (raw.category_name as string) ?? (raw.name as string) ?? "",
    description: (raw.description as string) || undefined,
    color: (raw.color as string) || undefined,
    agreement_count: (raw.agreements_count as number) ?? (raw.agreement_count as number) ?? 0,
    created_at: (raw.created_at as string) || undefined,
    updated_at: (raw.updated_at as string) || undefined,
  };
}

function extractItems(response: any): any[] {
  let items = response?.data ?? [];
  if (!Array.isArray(items) && items?.data && Array.isArray(items.data)) {
    items = items.data;
  }
  if (!Array.isArray(items)) return [];
  return items;
}

export const agreementCategoryApi = {
  async getAll(): Promise<AgreementCategory[]> {
    const { data: response } = await apiClient.get("/agreement-categories");
    return extractItems(response).map(mapCategory);
  },

  async getById(id: number): Promise<AgreementCategory | undefined> {
    const { data: response } = await apiClient.get(`/agreement-categories/${id}`);
    return response?.data ? mapCategory(response.data) : undefined;
  },

  async create(data: { name: string; description?: string; color?: string }): Promise<AgreementCategory> {
    const { data: response } = await apiClient.post("/agreement-categories", {
      category_name: data.name,
      description: data.description || "",
      color: data.color || "",
    });
    return mapCategory(response?.data ?? {});
  },

  async update(id: number, data: { name: string; description?: string; color?: string }): Promise<AgreementCategory | undefined> {
    const payload: Record<string, unknown> = {
      category_name: data.name,
    };
    if (data.description !== undefined) payload.description = data.description;
    if (data.color !== undefined) payload.color = data.color;

    const { data: response } = await apiClient.put(`/agreement-categories/${id}`, payload);
    return response?.data ? mapCategory(response.data) : undefined;
  },

  async remove(id: number): Promise<boolean> {
    try {
      await apiClient.delete(`/agreement-categories/${id}`);
      return true;
    } catch {
      return false;
    }
  },
};
