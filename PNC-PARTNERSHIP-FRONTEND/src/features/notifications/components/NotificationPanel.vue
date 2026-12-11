<template>
  <Transition
    enter-active-class="transition-all duration-200 ease-out"
    enter-from-class="opacity-0 translate-y-2 scale-95"
    enter-to-class="opacity-100 translate-y-0 scale-100"
    leave-active-class="transition-all duration-150 ease-in"
    leave-from-class="opacity-100 translate-y-0 scale-100"
    leave-to-class="opacity-0 translate-y-2 scale-95"
  >
    <div
      v-if="show"
      class="absolute right-0 mt-3 w-[420px] max-w-[calc(100vw-1.5rem)] bg-paper rounded-2xl shadow-2xl z-[60] overflow-hidden border border-sky-100/80 notification-panel"
      @click.stop
    >
      <!-- Header -->
      <div class="px-5 py-4 border-b border-sky-100/60 bg-gradient-to-r from-sky-50/80 to-white">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-xl bg-info/10 flex items-center justify-center relative">
              <svg class="w-4.5 h-4.5 text-info" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
              <span
                v-if="unreadCount > 0"
                class="absolute -top-1 -right-1 w-3.5 h-3.5 flex items-center justify-center bg-danger text-white text-[8px] font-bold rounded-full"
              >{{ unreadCount > 9 ? '9+' : unreadCount }}</span>
            </div>
            <div>
              <h3 class="font-semibold text-[15px] text-ink">Notifications</h3>
              <p class="text-[11px] text-ink/50 font-medium">
                <template v-if="unreadCount > 0">{{ unreadCount }} unread</template>
                <template v-else>All caught up</template>
              </p>
            </div>
          </div>
          <div class="flex items-center gap-1.5">
            <button
              v-if="unreadCount > 0"
              @click="markAllAsRead"
              class="text-xs font-semibold text-info hover:text-info/80 transition-all duration-200 px-3 py-1.5 rounded-lg hover:bg-info/5 hover:shadow-sm active:scale-95"
            >
              <span class="flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Mark all read
              </span>
            </button>
            <!-- Sound toggle -->
            <button
              @click="handleToggleSound"
              :title="soundEnabled ? 'Mute notification sounds' : 'Enable notification sounds'"
              class="p-1.5 rounded-lg transition-all duration-200 active:scale-90"
              :class="soundEnabled
                ? 'text-info/70 hover:text-info hover:bg-info/5'
                : 'text-ink/30 hover:text-ink/50 hover:bg-gray-100'"
            >
              <!-- Sound on icon -->
              <svg v-if="soundEnabled" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
              </svg>
              <!-- Sound off icon -->
              <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75L19.5 12m0 0l2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6l4.72-4.72a.75.75 0 011.28.531v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" />
              </svg>
            </button>
            <button
              @click="$emit('close')"
              class="p-1.5 hover:bg-gray-100 rounded-lg transition-all duration-200 text-ink/40 hover:text-ink/70 active:scale-90"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Tabs -->
      <div class="flex border-b border-sky-100/60 px-4 pt-3 gap-0.5 overflow-x-auto scrollbar-none">
        <button
          v-for="tab in tabs"
          :key="tab.key"
          @click="activeTab = tab.key"
          class="relative px-3.5 py-2 text-xs font-medium transition-all duration-200 rounded-t-lg whitespace-nowrap"
          :class="activeTab === tab.key
            ? 'text-info bg-info/5 shadow-sm'
            : 'text-ink/50 hover:text-ink/70 hover:bg-gray-50/60'"
        >
          {{ tab.label }}
          <Transition
            enter-active-class="transition-all duration-200"
            enter-from-class="opacity-0 scale-50"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition-all duration-150"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-50"
          >
            <span
              v-if="tab.count > 0"
              :key="tab.count"
              class="ml-1.5 inline-flex items-center justify-center min-w-[18px] h-[18px] rounded-full text-[10px] font-bold"
              :class="tab.key === 'all'
                ? 'bg-info/10 text-info'
                : tab.key === 'partners'
                  ? 'bg-success/10 text-success'
                  : tab.key === 'expiring'
                    ? 'bg-warning/10 text-warning'
                    : 'bg-danger/10 text-danger'"
            >
              {{ tab.count > 9 ? '9+' : tab.count }}
            </span>
          </Transition>
          <!-- Active tab indicator -->
          <div
            v-if="activeTab === tab.key"
            class="absolute bottom-0 left-2 right-2 h-0.5 bg-info rounded-full"
          />
        </button>
      </div>

      <!-- Notification List -->
      <div class="max-h-[380px] overflow-y-auto overscroll-contain notification-scroll">
        <!-- Empty state -->
        <div v-if="filteredNotifications.length === 0" class="flex flex-col items-center justify-center py-14 px-6">
          <div
            class="w-20 h-20 rounded-full flex items-center justify-center mb-5 transition-all duration-300"
            :class="emptyState.iconBg"
          >
            <span v-html="emptyState.icon" class="w-10 h-10 flex items-center justify-center" />
          </div>
          <p class="text-sm font-semibold text-ink/70">{{ emptyState.title }}</p>
          <p v-if="emptyState.subtitle" class="text-xs text-ink/40 mt-1.5 text-center max-w-[220px]">{{ emptyState.subtitle }}</p>
        </div>

        <!-- Notification items -->
        <template v-for="(group, groupIndex) in groupedNotifications" :key="groupIndex">
          <!-- Section header for date groups -->
          <div v-if="group.label" class="px-5 pt-4 pb-1.5">
            <span class="text-[11px] font-semibold uppercase tracking-[0.12em] text-ink/40">{{ group.label }}</span>
          </div>

          <div
            v-for="notification in group.items"
            :key="notification.id"
            @click="handleNotificationClick(notification)"
            class="relative flex items-start gap-3.5 px-5 py-4 cursor-pointer transition-all duration-200 group/item overflow-hidden"
            :class="[
              notification.is_read
                ? 'hover:bg-sky-50/50'
                : 'bg-gradient-to-r from-info/[0.02] to-transparent hover:from-info/[0.05] hover:to-info/[0.02]',
            ]"
          >
            <!-- Left accent bar -->
            <div
              class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full transition-all duration-300 group-hover/item:w-[4px]"
              :class="accentBarClass(notification.type)"
            />

            <!-- New indicator -->
            <div
              v-if="isNew(notification.created_at)"
              class="absolute top-2 right-3"
            >
              <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-info/10 text-info animate-pulse-soft">
                NEW
              </span>
            </div>

            <!-- Icon with hover scale -->
            <div
              class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5 transition-all duration-300 group-hover/item:scale-110 group-hover/item:shadow-lg"
              :class="[iconBgClass(notification.type), iconShadowClass(notification.type)]"
            >
              <span v-html="iconForType(notification.type)" class="w-5 h-5 flex items-center justify-center" />
            </div>

            <!-- Content -->
            <div class="flex-1 min-w-0 pt-0.5">
              <div class="flex items-start justify-between gap-2">
                <p
                  class="text-[13px] leading-snug transition-colors duration-200"
                  :class="notification.is_read
                    ? 'text-ink/70 font-medium'
                    : 'text-ink font-semibold'"
                >
                  {{ notification.title }}
                </p>
                <!-- Animated unread dot -->
                <Transition name="dot-pop">
                  <span
                    v-if="!notification.is_read"
                    class="w-2.5 h-2.5 rounded-full bg-info flex-shrink-0 mt-1 ring-2 ring-info/20"
                  />
                </Transition>
              </div>
              <p class="text-xs text-ink/50 mt-0.5 leading-relaxed line-clamp-2">{{ notification.message }}</p>
              <div class="flex items-center gap-2.5 mt-2">
                <span
                  class="text-[11px] text-ink/40 flex items-center gap-1"
                  :title="new Date(notification.created_at).toLocaleString()"
                >
                  <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  {{ timeAgo(notification.created_at) }}
                </span>
                <span
                  class="text-[10px] font-semibold px-2 py-0.5 rounded-md transition-all duration-200"
                  :class="badgeClass(notification.type)"
                >
                  {{ badgeLabel(notification.type) }}
                </span>

                <!-- Urgency bar for expiring agreements -->
                <span
                  v-if="notification.type === 'agreement_expiring'"
                  class="ml-auto flex items-center gap-1"
                  :title="urgencyLabel(notification.message)"
                >
                  <span
                    class="w-14 h-1.5 rounded-full bg-gray-100 overflow-hidden"
                  >
                    <span
                      class="block h-full rounded-full transition-all duration-700"
                      :class="urgencyBarClass(notification.message)"
                      :style="{ width: urgencyPercent(notification.message) + '%' }"
                    />
                  </span>
                </span>
              </div>
            </div>
          </div>
        </template>
      </div>

      <!-- Footer -->
      <div class="px-5 py-3.5 border-t border-sky-100/60 bg-gradient-to-r from-sky-50/50 to-white">
        <button
          @click="showAllInSidebar"
          class="w-full flex items-center justify-center gap-1.5 text-xs font-semibold text-info hover:text-info/80 transition-all duration-200 py-1.5 rounded-lg hover:bg-info/5 active:scale-[0.98]"
        >
          View all notifications
          <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useNotificationStore, type NotificationItem } from '../store'
import { isNotificationSoundEnabled, toggleNotificationSound } from '../useNotificationSound'

interface Props {
  show: boolean
}

defineProps<Props>()

const emit = defineEmits<{
  close: []
}>()

const notificationStore = useNotificationStore()
const activeTab = ref<'all' | 'partners' | 'expiring' | 'expired'>('all')
const soundEnabled = ref(isNotificationSoundEnabled())

function handleToggleSound(): void {
  soundEnabled.value = toggleNotificationSound()
}


const tabs = computed(() => [
  {
    key: 'all' as const,
    label: 'All',
    count: notificationStore.notifications.filter(n => !n.is_read).length,
  },
  {
    key: 'partners' as const,
    label: 'New Partners',
    count: notificationStore.notifications.filter(n => n.type === 'partner_registered' && !n.is_read).length,
  },
  {
    key: 'expiring' as const,
    label: 'Expiring Agreement',
    count: notificationStore.notifications.filter(n => n.type === 'agreement_expiring' && !n.is_read).length,
  },
  {
    key: 'expired' as const,
    label: 'Expired Agreement',
    count: notificationStore.notifications.filter(n => n.type === 'agreement_expired' && !n.is_read).length,
  },
])

const unreadCount = computed(() => notificationStore.unreadCount)

const typeMap: Record<string, string> = {
  partners: 'partner_registered',
  expiring: 'agreement_expiring',
  expired: 'agreement_expired',
}

const filteredNotifications = computed(() => {
  const all = notificationStore.notifications
  if (activeTab.value === 'all') return all
  return all.filter(n => n.type === typeMap[activeTab.value])
})

// Empty state per tab
const emptyState = computed(() => {
  const states: Record<string, { icon: string; iconBg: string; title: string; subtitle: string }> = {
    all: {
      icon: '<svg class="w-10 h-10 text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>',
      iconBg: 'bg-sky-50',
      title: 'All caught up!',
      subtitle: 'No notifications to show right now',
    },
    partners: {
      icon: '<svg class="w-10 h-10 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>',
      iconBg: 'bg-success/5',
      title: 'No new partners',
      subtitle: '',
    },
    expiring: {
      icon: '<svg class="w-10 h-10 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
      iconBg: 'bg-warning/5',
      title: 'All agreements in good shape',
      subtitle: '',
    },
    expired: {
      icon: '<svg class="w-10 h-10 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>',
      iconBg: 'bg-danger/5',
      title: 'No expired agreements',
      subtitle: '',
    },
  }
  return states[activeTab.value] ?? states.all
})

// Group notifications by date
const groupedNotifications = computed(() => {
  const items = filteredNotifications.value
  if (items.length === 0) return []

  const groups: { label: string; items: NotificationItem[] }[] = []
  const now = new Date()
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())
  const yesterday = new Date(today)
  yesterday.setDate(yesterday.getDate() - 1)
  const weekAgo = new Date(today)
  weekAgo.setDate(weekAgo.getDate() - 7)

  const todayItems: NotificationItem[] = []
  const yesterdayItems: NotificationItem[] = []
  const weekItems: NotificationItem[] = []
  const olderItems: NotificationItem[] = []

  for (const item of items) {
    const date = new Date(item.created_at)
    const day = new Date(date.getFullYear(), date.getMonth(), date.getDate())
    if (day.getTime() === today.getTime()) {
      todayItems.push(item)
    } else if (day.getTime() === yesterday.getTime()) {
      yesterdayItems.push(item)
    } else if (day >= weekAgo) {
      weekItems.push(item)
    } else {
      olderItems.push(item)
    }
  }

  if (todayItems.length > 0) groups.push({ label: 'Today', items: todayItems })
  if (yesterdayItems.length > 0) groups.push({ label: 'Yesterday', items: yesterdayItems })
  if (weekItems.length > 0) groups.push({ label: 'This Week', items: weekItems })
  if (olderItems.length > 0) groups.push({ label: 'Older', items: olderItems })

  return groups
})

function isNew(dateStr: string): boolean {
  const diffMs = Date.now() - new Date(dateStr).getTime()
  return diffMs < 60000 // within 1 minute
}

function handleNotificationClick(notification: NotificationItem): void {
  if (!notification.is_read) {
    notificationStore.markAsRead(notification.id)
  }
}

function markAllAsRead(): void {
  notificationStore.markAllAsRead()
}

function showAllInSidebar(): void {
  emit('close')
}

function timeAgo(dateStr: string): string {
  const now = new Date()
  const date = new Date(dateStr)
  const diffMs = now.getTime() - date.getTime()
  const diffMins = Math.floor(diffMs / 60000)
  const diffHours = Math.floor(diffMins / 60)
  const diffDays = Math.floor(diffHours / 24)

  if (diffMins < 1) return 'Just now'
  if (diffMins === 1) return '1 min ago'
  if (diffMins < 60) return `${diffMins} min ago`
  if (diffHours === 1) return '1 hour ago'
  if (diffHours < 24) return `${diffHours} hours ago`
  if (diffDays === 1) return 'Yesterday'
  if (diffDays < 7) return `${diffDays} days ago`
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}

// ─── Urgency helpers for expiring agreements ─────────────

function extractDaysLeft(message: string): number | null {
  const match = message.match(/(\d+)\s*day/i)
  return match ? parseInt(match[1], 10) : null
}

function urgencyPercent(message: string): number {
  const days = extractDaysLeft(message)
  if (days === null) return 0
  return Math.min(100, Math.max(0, ((30 - days) / 30) * 100))
}

function urgencyLabel(message: string): string {
  const days = extractDaysLeft(message)
  if (days === null) return ''
  if (days <= 3) return `Critical — only ${days} days left!`
  if (days <= 7) return `Urgent — ${days} days remaining`
  return `${days} days remaining`
}

function urgencyBarClass(message: string): string {
  const days = extractDaysLeft(message)
  if (days === null) return 'bg-gray-300'
  if (days <= 3) return 'bg-gradient-to-r from-red-500 to-red-400'
  if (days <= 7) return 'bg-gradient-to-r from-amber-500 to-amber-400'
  return 'bg-gradient-to-r from-amber-400 to-yellow-300'
}

// ─── Icon / badge helpers ────────────────────────────────

function accentBarClass(type: string): string {
  const classes: Record<string, string> = {
    partner_registered: 'bg-success',
    agreement_expiring: 'bg-warning',
    agreement_expired: 'bg-danger',
  }
  return classes[type] ?? 'bg-info'
}

function iconForType(type: string): string {
  const icons: Record<string, string> = {
    partner_registered: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>',

    agreement_expiring: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    agreement_expired: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>',
  }
  return icons[type] ?? icons.partner_registered
}

function iconBgClass(type: string): string {
  const classes: Record<string, string> = {
    partner_registered: 'bg-success/10 text-success',
    agreement_expiring: 'bg-warning/10 text-warning',
    agreement_expired: 'bg-danger/10 text-danger',
  }
  return classes[type] ?? 'bg-info/10 text-info'
}

function iconShadowClass(type: string): string {
  const classes: Record<string, string> = {
    partner_registered: 'shadow-success/10',
    agreement_expiring: 'shadow-warning/10',
    agreement_expired: 'shadow-danger/10',
  }
  return classes[type] ?? 'shadow-info/10'
}

function badgeLabel(type: string): string {
  const labels: Record<string, string> = {
    partner_registered: 'Partner',
    agreement_expiring: 'Expiring',
    agreement_expired: 'Expired',
  }
  return labels[type] ?? 'Info'
}

function badgeClass(type: string): string {
  const classes: Record<string, string> = {
    partner_registered: 'bg-success/8 text-success',
    agreement_expiring: 'bg-warning/8 text-warning',
    agreement_expired: 'bg-danger/8 text-danger',
  }
  return classes[type] ?? 'bg-info/8 text-info'
}

// ─── Escape key ──────────────────────────────────────────

function handleEscape(e: KeyboardEvent): void {
  if (e.key === 'Escape') {
    emit('close')
  }
}

onMounted(() => {
  document.addEventListener('keydown', handleEscape)
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleEscape)
})
</script>

<style scoped>
.notification-panel {
  box-shadow:
    0 4px 6px -1px rgba(0, 0, 0, 0.03),
    0 10px 15px -3px rgba(0, 0, 0, 0.05),
    0 20px 40px -4px rgba(0, 0, 0, 0.08);
}

.notification-scroll::-webkit-scrollbar {
  width: 4px;
}
.notification-scroll::-webkit-scrollbar-track {
  background: transparent;
}
.notification-scroll::-webkit-scrollbar-thumb {
  background: #e2e8f0;
  border-radius: 999px;
}
.notification-scroll::-webkit-scrollbar-thumb:hover {
  background: #cbd5e1;
}

.scrollbar-none::-webkit-scrollbar {
  display: none;
}
.scrollbar-none {
  -ms-overflow-style: none;
  scrollbar-width: none;
}

/* Unread dot pop animation */
.dot-pop-enter-active {
  transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.dot-pop-leave-active {
  transition: all 0.2s ease-in;
}
.dot-pop-enter-from {
  opacity: 0;
  transform: scale(0);
}
.dot-pop-leave-to {
  opacity: 0;
  transform: scale(0);
}
</style>
