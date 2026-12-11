import apiClient from "../../../services/api";
import type { ApiResponse } from "../../../services/types";
import type { NotificationItem } from "../store";

export interface UnreadCountResponse {
  count: number;
}

/**
 * Extract the inner data array from various API response shapes.
 * Laravel can return:
 *   { data: [...] }
 *   { success: true, data: [...] }
 *   { data: { data: [...] } }
 */
function extractItems(response: any): any[] {
  let items = response?.data ?? [];
  if (!Array.isArray(items) && items?.data && Array.isArray(items.data)) {
    items = items.data;
  }
  if (!Array.isArray(items)) return [];
  return items;
}

function mapNotification(raw: Record<string, unknown>): NotificationItem {
  return {
    id: Number(raw.id) || 0,
    user_id: Number(raw.user_id) || 0,
    title: (raw.title as string) || "",
    message: (raw.message as string) || "",
    type: (raw.type as NotificationItem["type"]) || "partner_registered",
    is_read: raw.is_read === true || raw.is_read === 1 || raw.is_read === "1",
    created_at: (raw.created_at as string) || "",
    updated_at: (raw.updated_at as string) || "",
  };
}

export const notificationApi = {
  /**
   * Fetch all notifications for the current user.
   */
  async getAll(): Promise<NotificationItem[]> {
    const { data: response } = await apiClient.get<
      ApiResponse<NotificationItem[]>
    >("/notifications");
    return extractItems(response).map(mapNotification);
  },

  /**
   * Fetch the unread notification count.
   */
  async getUnreadCount(): Promise<number> {
    const { data: response } = await apiClient.get<
      ApiResponse<UnreadCountResponse>
    >("/notifications/unread-count");
    return response?.data?.count ?? 0;
  },

  /**
   * Mark a single notification as read.
   */
  async markAsRead(id: number): Promise<void> {
    await apiClient.post(`/notifications/${id}/read`);
  },

  /**
   * Mark all notifications as read.
   */
  async markAllAsRead(): Promise<void> {
    await apiClient.post("/notifications/read-all");
  },
};
