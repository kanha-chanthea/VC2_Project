import apiClient from "../../../services/api";
import type { ApiResponse, ContactData } from "../../../services/types";

export interface CreateContactPayload {
  partner_id: number;
  full_name: string;
  position: string;
  email: string;
  phone: string[];
  is_primary?: boolean;
  status?: string;
}

export interface UpdateContactPayload {
  partner_id: number;
  full_name: string;
  position: string;
  email: string;
  phone: string[];
  is_primary?: boolean;
  status?: string;
}

export const contactApi = {
  async getAll(): Promise<ContactData[]> {
    const { data: response } = await apiClient.get<ApiResponse<ContactData[]>>("/contacts");
    return response.data;
  },

  async getById(id: number): Promise<ContactData> {
    const { data: response } = await apiClient.get<ApiResponse<ContactData>>(`/contacts/${id}`);
    return response.data;
  },

  async create(payload: CreateContactPayload): Promise<ContactData> {
    const { data: response } = await apiClient.post<ApiResponse<ContactData>>("/contacts", payload);
    return response.data;
  },

  async update(id: number, payload: UpdateContactPayload): Promise<ContactData> {
    const { data: response } = await apiClient.put<ApiResponse<ContactData>>(`/contacts/${id}`, payload);
    return response.data;
  },

  async remove(id: number): Promise<void> {
    await apiClient.delete(`/contacts/${id}`);
  },

  async setPrimary(id: number): Promise<ContactData> {
    const { data: response } = await apiClient.patch<ApiResponse<ContactData>>(`/contacts/${id}/set-primary`);
    return response.data;
  },
};

export const getContacts = () => contactApi.getAll();
