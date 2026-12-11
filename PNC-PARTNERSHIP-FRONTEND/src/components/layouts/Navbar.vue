<template>
    <header
        class="sticky top-0 z-50 bg-gradient-to-r from-sky-700 to-sky-700 shadow-lg border-b border-sky-800 transition-all duration-300">
        <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4">
            <!-- Left Section -->
            <div class="flex items-center gap-2 sm:gap-6 flex-1 min-w-0">
                <!-- Hamburger menu for mobile/tablet -->
                <button
                    class="p-2 hover:bg-info/20 rounded-lg transition-all duration-200 text-paper/80 hover:text-paper md:hidden flex-shrink-0"
                    @click="$emit('toggle-sidebar')"
                    title="Toggle sidebar"
                    aria-label="Toggle sidebar navigation"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-sky-500/20 rounded-xl flex items-center justify-center ring-1 ring-sky-400/30 flex-shrink-0">
                        <img src="../../assets/images/image.png" alt="PNC Logo" class="w-10 h-10 sm:w-12 sm:h-12 rounded-[50px] object-contain" />
                    </div>
                    <div class="hidden sm:block min-w-0">
                        <h1 class="text-paper font-bold text-sm sm:text-lg tracking-tight truncate">PNC Partnership</h1>
                        <p class="text-paper/80 text-[11px] lg:text-xs font-medium truncate">Partnership Management System</p>
                    </div>
                </div>
            </div>

            <!-- Right Section - Icons & User Menu -->
            <div class="flex items-center gap-2 sm:gap-4">
                <!-- Notifications Button -->
                <div class="relative" ref="notificationRef">
                    <button @click="toggleNotifications"
                        class="relative p-1.5 sm:p-2 hover:bg-info/20 rounded-lg transition-all duration-200 text-paper/80 hover:text-paper group/bell"
                        :title="unreadCount ? `${unreadCount} unread notifications` : 'No notifications'">
                        <svg class="w-5 h-5 transition-transform duration-200 group-hover/bell:scale-110"
                            :class="{ 'animate-bell-ring': unreadCount > 0 }"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span v-if="unreadCount"
                            class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] flex items-center justify-center bg-danger text-white text-[10px] font-bold rounded-full ring-2 ring-sky-600 px-1 animate-badge-pulse">{{ unreadCount > 9 ? '9+' : unreadCount }}</span>
                    </button>

                    <!-- Notification Panel Dropdown -->
                    <NotificationPanel :show="notificationsOpen" @close="notificationsOpen = false" />
                </div>
                <!-- User Menu -->
                <div class="relative pl-2 sm:pl-3 border-l border-paper/10">
                    <button @click="toggleUserMenu"
                        class="flex items-center gap-2 sm:gap-3 px-2 sm:px-4 py-2 sm:py-2.5 hover:bg-info/20 rounded-xl transition-all duration-200 text-paper/80 hover:text-paper text-sm font-medium group">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full ring-2 ring-paper/20 group-hover:ring-info/50 transition-all overflow-hidden flex-shrink-0">
                            <img v-if="hasAvatar" :src="avatarSrcWithCacheBust" alt="User" class="w-full h-full object-cover"
                                @error="onAvatarError" />
                            <div v-else class="w-full h-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center">
                                <span class="text-xs font-bold text-white">{{ displayInitials }}</span>
                            </div>
                        </div>
                        <span class="hidden sm:inline">{{ userName }}</span>
                        <svg class="hidden sm:block w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': userMenuOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- User Dropdown Menu -->
                    <div v-if="userMenuOpen"
                        class="absolute right-0 mt-2 w-56 bg-paper rounded-xl shadow-2xl z-50 overflow-hidden border border-gray-100 animate-in fade-in slide-in-from-top-2 duration-200">
                        <div class="bg-gradient-to-r from-info/5 to-info/10 px-4 py-3.5 border-b border-gray-100">
                            <p class="font-semibold text-ink">{{ userName }}</p>
                            <p class="text-xs text-ink/60 mt-0.5">{{ userRole }}</p>
                        </div>
                        <div class="py-1.5">
                            <router-link to="/profile" @click="userMenuOpen = false"
                                class="flex items-center gap-3 px-4 py-2.5 hover:bg-info/5 transition-colors text-ink/70 hover:text-ink text-sm font-medium">
                                <span class="w-5 h-5 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                Profile
                            </router-link>
                        </div>
                        <div class="border-t border-gray-100 py-1.5">
                            <button @click="logout"
                                class="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-danger/5 transition-colors text-danger text-sm font-medium text-left group">
                                <span class="w-5 h-5 flex items-center justify-center">
                                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </span>
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { usePermissionStore } from '../../stores/permission'
import { useNotificationStore } from '../../features/notifications/store'
import { useProfileStore } from '../../features/profile/store'
import NotificationPanel from '../../features/notifications/components/NotificationPanel.vue'

interface NavbarProps {
    title?: string
    crumbs?: Array<{ label: string; to?: string }>
}

withDefaults(defineProps<NavbarProps>(), {
    title: 'Dashboard'
})

const emit = defineEmits<{
    'toggle-sidebar': []
}>()

const router = useRouter()
const authStore = useAuthStore()
const permissionStore = usePermissionStore()
const notificationStore = useNotificationStore()
const profileStore = useProfileStore()
const searchQuery = ref('')
const userMenuOpen = ref(false)
const notificationsOpen = ref(false)
const unreadCount = computed(() => notificationStore.unreadCount)

onMounted(() => {
  notificationStore.fetchUnreadCount()
})
const userName = computed(() => authStore.user?.name || 'User')
const avatarError = ref(false)
const avatarCacheKey = ref(Date.now())

// Show avatars that legitimately exist; when error or none, show initials
const hasAvatar = computed(() => {
  return !avatarError.value && profileStore.profile?.avatarUrl
})

// Cache-busting: append ?t=timestamp so browser fetches fresh image after update
const avatarSrcWithCacheBust = computed(() => {
  const url = profileStore.profile?.avatarUrl
  if (!url) return ''
  const separator = url.includes('?') ? '&' : '?'
  return `${url}${separator}t=${avatarCacheKey.value}`
})

// Show initials from profile (fallback to first letter of user name)
const displayInitials = computed(() => {
  if (profileStore.initials) return profileStore.initials
  const name = authStore.user?.name || ''
  return name.charAt(0).toUpperCase() || 'U'
})

const userRole = computed(() => permissionStore.roles?.length ? permissionStore.roles[0] : '')
const userAvatarFallbackSrc = 'data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%20width=%2248%22%20height=%2248%22%20viewBox=%220%200%2048%2048%22%3E%3Crect%20width=%2248%22%20height=%2248%22%20rx=%2214%22%20fill=%22%231d4ed8%22/%3E%3Cpath%20d=%22M24%2010c-5%200-9%204-9%209s4%209%209%209%209-4%209-9-4-9-9-9Zm0%2018c-7%200-13%204-13%2010v1h26v-1c0-6-6-10-13-10Z%22%20fill=%22%23fff%22/%3E%3C/svg%3E'
const userAvatarSrc = ref(userAvatarFallbackSrc)
const onAvatarError = () => {
  avatarError.value = true
}

// Reset avatar state when URL changes (e.g. user uploads new avatar)
watch(() => profileStore.profile?.avatarUrl, () => {
  avatarError.value = false
  avatarCacheKey.value = Date.now()
})

// Load profile avatar on mount so navbar avatar is available
onMounted(() => {
  if (!profileStore.profile && !profileStore.loading) {
    profileStore.fetchProfile()
  }
})

// ─── UI Actions ─────────────────────────────────────────

const toggleUserMenu = () => {
    userMenuOpen.value = !userMenuOpen.value
    notificationsOpen.value = false
}

const toggleNotifications = () => {
    notificationsOpen.value = !notificationsOpen.value
    userMenuOpen.value = false
    if (notificationsOpen.value) {
      notificationStore.fetchNotifications()
    }
}

const logout = () => {
    authStore.logout();
    router.push({ name: 'Login' });
}

// Click outside handler
const notificationRef = ref<HTMLElement | null>(null)

const handleClickOutside = (e: MouseEvent) => {
  if (notificationRef.value && !notificationRef.value.contains(e.target as Node)) {
    notificationsOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>
