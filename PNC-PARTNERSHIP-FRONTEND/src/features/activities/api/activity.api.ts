import apiClient from "../../../services/api"

export interface ActivityData {
  id: number
  partner_id: number
  activity_type: string[]
  title: string
  activity_date: string
  location: string
  description: string | null
  created_by: number
  created_at: string
  updated_at: string
  partner?: {
    id: number
    /** API returns `name`, seed data uses `partner_name` — support both */
    name?: string
    partner_name?: string
  }
  creator?: {
    id: number
    name: string
  }
}

export interface CreateActivityPayload {
  partner_id: number
  activity_type: string[]
  title?: string
  activity_date: string
  location: string
  description?: string | null
  start_time?: string
}

/** Pagination metadata from backend */
export interface PaginationMeta {
  currentPage: number
  lastPage: number
  perPage: number
  total: number
}

function extractPagination(response: any): PaginationMeta {
  const p = response?.pagination
  return {
    currentPage: p?.current_page ?? 1,
    lastPage: p?.last_page ?? 1,
    perPage: p?.per_page ?? 20,
    total: p?.total ?? 0,
  }
}

function extractItems(response: any): any[] {
  const items = response?.data ?? response ?? []
  return Array.isArray(items) ? items : []
}

const activityApi = {
  async getAll(page = 1, perPage = 20): Promise<{ items: ActivityData[]; pagination: PaginationMeta }> {
    const { data: response } = await apiClient.get("/activities", { params: { page, per_page: perPage } })
    return { items: extractItems(response), pagination: extractPagination(response) }
  },

  async getById(id: number): Promise<ActivityData> {
    const { data: response } = await apiClient.get(`/activities/${id}`)
    return response?.data ?? response
  },

  async create(payload: CreateActivityPayload): Promise<ActivityData> {
    const { data: response } = await apiClient.post("/activities", payload)
    return response?.data ?? response
  },

  async update(id: number, payload: CreateActivityPayload): Promise<ActivityData> {
    const { data: response } = await apiClient.put(`/activities/${id}`, payload)
    return response?.data ?? response
  },

  async remove(id: number): Promise<void> {
    await apiClient.delete(`/activities/${id}`)
  },
}

export default activityApi
