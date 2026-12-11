export interface ApiError {
  message: string;
  status: number;
  data?: unknown;
}

export interface LoginRequest {
  email: string;
  password: string;
}

export interface LoginResponse {
  token: string;
  user: {
    id: string;
    email: string;
    name: string;
  };
}

export interface PartnerInfo {
  id: number;
  partner_name: string;
  status?: string;
}

export interface ContactData {
  id: number;
  partner_id: number;
  full_name: string;
  position: string;
  email: string;
  phone: string[];
  is_primary: boolean;
  status?: string;
  created_at: string;
  updated_at: string;
  partner?: PartnerInfo;
}

export interface ApiResponse<T> {
  success: boolean;
  message: string;
  data: T;
}

export interface ContactFilters {
  search: string;
  position: string;
  primary: string;
  active: string;
}

export interface PaginationMeta {
  currentPage: number;
  perPage: number;
  total: number;
  lastPage: number;
}
