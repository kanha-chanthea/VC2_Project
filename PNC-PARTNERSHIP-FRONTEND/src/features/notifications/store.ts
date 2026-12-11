import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { notificationApi } from './api/notification.api'
import { playNotificationSound } from './useNotificationSound'

export type NotificationType = 'partner_registered' | 'agreement_expiring' | 'agreement_expired'

export interface NotificationItem {
  id: number
  user_id: number
  title: string
  message: string
  type: string
  is_read: boolean
  created_at: string
  updated_at: string
  reference_type?: string | null
  reference_id?: number | null
}

export const useNotificationStore = defineStore('notification', () => {
  const unreadCount = ref(0)
  const notifications = ref<NotificationItem[]>([])
  // Track whether we successfully connected to the backend
  const connected = ref(false)
  const loading = ref(false)
  const error = ref<string | null>(null)
  const pollingTimer = ref<ReturnType<typeof setInterval> | null>(null)

  /** True when we've fallen back to sample/demo data */
  const usingSampleData = computed(() => !connected.value && notifications.value.length > 0)

  /** Track how many local (negative-id) notifications we've added ourselves */
  let localNotificationCount = 0

  // ── API-backed operations ─────────────────────────────────

  async function fetchUnreadCount(): Promise<void> {
    try {
      const serverCount = await notificationApi.getUnreadCount()
      // Use the larger of server count or our local additions so local notifications
      // are never lost until the user reads them or the panel is opened.
      unreadCount.value = Math.max(serverCount, localNotificationCount)
      connected.value = true
    } catch {
      // Backend unavailable — keep previous count (or 0)
      if (!connected.value) {
        unreadCount.value = Math.max(unreadCount.value, localNotificationCount)
      }
    }
  }

  async function fetchNotifications(): Promise<void> {
    loading.value = true
    error.value = null

    try {
      const items = await notificationApi.getAll()
      if (items.length > 0) {
        // Merge: keep local (negative-id) notifications on top, add server items below.
        // Remove old local notifications that now have a server counterpart (same type + title).
        const serverKeys = new Set(items.map(i => `${i.type}:${i.title}`))
        const localNotes = notifications.value.filter(
          n => n.id < 0 && !serverKeys.has(`${n.type}:${n.title}`)
        )
        notifications.value = [...localNotes, ...items]
        connected.value = true
      } else {
        // Backend returned empty array — still consider connected
        connected.value = true
        // Only seed sample if there are no local notifications at all
        if (notifications.value.length === 0) {
          seedSampleNotifications()
        }
      }
    } catch (err: any) {
      error.value = err?.message || 'Failed to fetch notifications'
      connected.value = false

      // Fall back to sample data so the UI is never blank
      if (notifications.value.length === 0) {
        seedSampleNotifications()
      }
    } finally {
      loading.value = false
    }
  }

  async function markAsRead(id: number): Promise<void> {
    const note = notifications.value.find(n => n.id === id)
    if (note) note.is_read = true
    unreadCount.value = Math.max(0, unreadCount.value - 1)
    // Decrement localNotificationCount when a local notification is read
    if (id < 0 && localNotificationCount > 0) {
      localNotificationCount--
    }

    if (connected.value) {
      try {
        await notificationApi.markAsRead(id)
      } catch {
        // Silent — local state already updated
      }
    }
  }

  async function markAllAsRead(): Promise<void> {
    notifications.value.forEach(n => n.is_read = true)
    unreadCount.value = 0
    localNotificationCount = 0

    if (connected.value) {
      try {
        await notificationApi.markAllAsRead()
      } catch {
        // Silent — local state already updated
      }
    }
  }

  // ── Local (offline-capable) operations ────────────────────

  function addLocalNotification(data: { type: NotificationType; title: string; message: string }): void {
    // Deduplicate by checking if a notification with the same title+message already exists
    const isDuplicate = notifications.value.some(
      n => n.title === data.title && n.message === data.message
    )
    if (isDuplicate) return

    const now = new Date()
    const newNotification: NotificationItem = {
      id: -(Date.now() + Math.floor(Math.random() * 10000)),
      user_id: 1,
      type: data.type,
      title: data.title,
      message: data.message,
      is_read: false,
      created_at: now.toISOString(),
      updated_at: now.toISOString(),
    }
    notifications.value.unshift(newNotification)
    unreadCount.value++
    localNotificationCount++

    // Play notification sound
    playNotificationSound(data.type)
  }

  function seedSampleNotifications(): void {
    const now = new Date()
    const sampleData: NotificationItem[] = [
      {
        id: -1,
        user_id: 1,
        type: 'partner_registered' as NotificationType,
        title: 'New Partner Registered',
        message: 'TechVista Solutions has registered as a new strategic technology partner.',
        is_read: false,
        created_at: new Date(now.getTime() - 2 * 60000).toISOString(),
        updated_at: new Date(now.getTime() - 2 * 60000).toISOString(),
      },
      {
        id: -2,
        user_id: 1,
        type: 'agreement_expiring' as NotificationType,
        title: 'Agreement Expiring Soon',
        message: 'The MOU with GreenFuture Alliance will expire in 7 days. Please review and renew if needed.',
        is_read: false,
        created_at: new Date(now.getTime() - 30 * 60000).toISOString(),
        updated_at: new Date(now.getTime() - 30 * 60000).toISOString(),
      },
      {
        id: -3,
        user_id: 1,
        type: 'agreement_expired' as NotificationType,
        title: 'Agreement Expired',
        message: 'The Service Agreement with DataCore Systems has expired. Action is required.',
        is_read: false,
        created_at: new Date(now.getTime() - 120 * 60000).toISOString(),
        updated_at: new Date(now.getTime() - 120 * 60000).toISOString(),
      },
      {
        id: -4,
        user_id: 1,
        type: 'partner_registered' as NotificationType,
        title: 'New Partner Registered',
        message: 'EduBridge International has joined as an education partnership member.',
        is_read: true,
        created_at: new Date(now.getTime() - 24 * 3600000).toISOString(),
        updated_at: new Date(now.getTime() - 24 * 3600000).toISOString(),
      },
      {
        id: -5,
        user_id: 1,
        type: 'agreement_expiring' as NotificationType,
        title: 'Agreement Expiring Soon',
        message: 'The Licensing Agreement with MediCare Innovations is due to expire in 14 days.',
        is_read: true,
        created_at: new Date(now.getTime() - 2 * 86400000).toISOString(),
        updated_at: new Date(now.getTime() - 2 * 86400000).toISOString(),
      },
      {
        id: -6,
        user_id: 1,
        type: 'agreement_expired' as NotificationType,
        title: 'Agreement Expired',
        message: 'The Sponsorship Agreement with Global Events Ltd has officially expired.',
        is_read: true,
        created_at: new Date(now.getTime() - 5 * 86400000).toISOString(),
        updated_at: new Date(now.getTime() - 5 * 86400000).toISOString(),
      },
    ]
    notifications.value = sampleData
    unreadCount.value = sampleData.filter(n => !n.is_read).length
  }

  return {
    // State
    unreadCount,
    notifications,
    connected,
    loading,
    error,
    pollingTimer,
    usingSampleData,
    // Backend operations
    fetchUnreadCount,
    fetchNotifications,
    markAsRead,
    markAllAsRead,
    // Local operations
    addLocalNotification,
  }
})
