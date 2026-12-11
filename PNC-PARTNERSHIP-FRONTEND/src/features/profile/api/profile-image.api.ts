import apiClient from "../../../services/api";
import type { ApiResponse } from "../../../services/types";

// ─── Types ────────────────────────────────────────────────────

export interface ProfileImage {
  id: number;
  user_id: number;
  file_path: string;
  original_name: string | null;
  mime_type: string | null;
  file_size: number | null;
  is_primary: boolean;
  is_deleted: boolean;
  created_at: string;
  updated_at: string;
}

// ─── Helpers ──────────────────────────────────────────────────

/**
 * Build the full public URL for a profile image from its stored file_path.
 * Laravel's public storage is at <APP_URL>/storage/{file_path}.
 * The VITE_API_BASE_URL includes /api prefix, so we strip it to get the app URL.
 */
const API_BASE = import.meta.env.VITE_API_BASE_URL || "";
const APP_BASE = API_BASE.replace(/\/api\/?$/, "");
const STORAGE_BASE = APP_BASE ? `${APP_BASE}/storage` : "/storage";

export function getProfileImageUrl(filePath: string): string {
  if (!filePath) return "";
  // If it's already a full URL, return as-is
  if (filePath.startsWith("http://") || filePath.startsWith("https://")) {
    return filePath;
  }
  return `${STORAGE_BASE}/${filePath.replace(/^\//, "")}`;
}

// ─── API ──────────────────────────────────────────────────────

/**
 * These methods are for future use when the backend /profile-images
 * endpoints are implemented for listing / setting-primary / deleting images.
 * Currently the avatar upload flows through /profile/avatar instead.
 */
export const profileImageApi = {
  /**
   * Upload a new profile image.
   * POST /api/profile-images
   */
  async upload(file: File): Promise<ProfileImage> {
    const formData = new FormData();
    formData.append("image", file);
    const { data: response } = await apiClient.post<ApiResponse<ProfileImage>>(
      "/profile-images",
      formData,
      { headers: { "Content-Type": "multipart/form-data" } }
    );
    return response.data;
  },

  /**
   * List all profile images for the authenticated user.
   * GET /api/profile-images
   */
  async getAll(): Promise<ProfileImage[]> {
    const { data: response } = await apiClient.get<ApiResponse<ProfileImage[]>>(
      "/profile-images"
    );
    return response.data ?? [];
  },

  /**
   * Get a single profile image by ID.
   * GET /api/profile-images/{id}
   */
  async getById(id: number): Promise<ProfileImage> {
    const { data: response } = await apiClient.get<ApiResponse<ProfileImage>>(
      `/profile-images/${id}`
    );
    return response.data;
  },

  /**
   * Set a profile image as the primary avatar.
   * PATCH /api/profile-images/{id}/primary
   */
  async setPrimary(id: number): Promise<ProfileImage> {
    const { data: response } = await apiClient.patch<ApiResponse<ProfileImage>>(
      `/profile-images/${id}/primary`
    );
    return response.data;
  },

  /**
   * Soft-delete a profile image (sets is_deleted = true).
   * DELETE /api/profile-images/{id}
   */
  async remove(id: number): Promise<void> {
    await apiClient.delete(`/profile-images/${id}`);
  },
};
