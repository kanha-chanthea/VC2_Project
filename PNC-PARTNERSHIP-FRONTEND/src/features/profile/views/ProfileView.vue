<template>
  <div class="max-w-7xl mx-auto">
    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight mb-6">Settings system</h1>

    <template v-if="profileStore.loading">
      <div class="animate-pulse space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden">
          <div class="h-[160px] sm:h-[180px] md:h-[200px] bg-gradient-to-br from-purple-300 via-indigo-300 to-blue-300"></div>
          <div class="px-5 pb-4">
            <div class="flex justify-center -mt-10 sm:-mt-11">
              <div class="w-[80px] h-[80px] sm:w-[90px] sm:h-[90px] md:w-[100px] md:h-[100px] rounded-full bg-slate-200 ring-[4px] ring-white"></div>
            </div>
            <div class="flex flex-col items-center mt-2 space-y-2">
              <div class="h-5 bg-slate-200 rounded w-40"></div>
              <div class="h-3 bg-slate-200 rounded w-52"></div>
              <div class="flex gap-2">
                <div class="h-5 bg-slate-200 rounded-full w-16"></div>
                <div class="h-5 bg-slate-200 rounded-full w-16"></div>
              </div>
            </div>
            <div class="flex justify-center gap-5 sm:gap-8 mt-3 pt-3 border-t border-slate-100">
              <div v-for="i in 4" :key="i" class="flex items-center gap-2">
                <div class="w-7 h-7 bg-slate-200 rounded-md"></div>
                <div class="flex items-baseline gap-1">
                  <div class="h-4 bg-slate-200 rounded w-8"></div>
                  <div class="h-3 bg-slate-200 rounded w-10"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

    <div
      v-else-if="profileStore.error"
      class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-12 text-center"
    >
      <EmptyState
        title="Failed to load profile"
        :description="profileStore.error"
        action-label="Try Again"
        @action="profileStore.fetchProfile()"
      />
    </div>

    <template v-else-if="profileStore.profile">
      <!-- Profile Banner -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="relative h-[160px] sm:h-[180px] md:h-[200px] overflow-hidden bg-gradient-to-br from-purple-500 via-indigo-500 to-blue-500">
          <div class="absolute inset-0 opacity-[0.12]">
            <svg width="100%" height="100%" viewBox="0 0 1200 300" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="100" cy="40" r="100" fill="white" />
              <circle cx="400" cy="200" r="70" fill="white" />
              <circle cx="700" cy="20" r="120" fill="white" />
              <circle cx="1050" cy="250" r="80" fill="white" />
              <circle cx="50" cy="280" r="50" fill="white" />
              <circle cx="1150" cy="60" r="60" fill="white" />
            </svg>
          </div>
          <img
            v-if="coverPreview || profileStore.profile.coverUrl"
            :src="coverPreview || profileStore.profile.coverUrl!"
            alt="Cover"
            class="absolute inset-0 w-full h-full object-cover"
          />
          <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-black/5 to-transparent"></div>
          <button
            class="absolute top-3 right-3 w-7 h-7 bg-white/80 backdrop-blur-md rounded-full flex items-center justify-center text-slate-500 hover:bg-white hover:text-indigo-600 transition-all shadow-sm hover:shadow-md hover:scale-105 active:scale-95 z-10"
            title="Change cover photo"
            @click="coverInputRef?.click()"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
            </svg>
          </button>
          <input
            ref="coverInputRef"
            type="file"
            accept="image/*"
            class="hidden"
            @change="handleCoverChange"
          />
        </div>

        <div class="relative px-5 pb-4">
          <div class="flex justify-center -mt-10 sm:-mt-11">              <div class="relative w-[80px] h-[80px] sm:w-[90px] sm:h-[90px] md:w-[100px] md:h-[100px]">
                <div class="w-full h-full rounded-full overflow-hidden ring-[4px] transition-all duration-300"
                  :class="avatarSuccessFlash ? 'ring-emerald-400 shadow-lg shadow-emerald-200/50' : 'ring-white shadow-lg'">
                  <img
                    v-if="avatarPreview || profileStore.profile.avatarUrl"
                    :src="avatarPreview || profileStore.profile.avatarUrl!"
                    alt="Avatar"
                    class="w-full h-full object-cover"
                  />
                  <div
                    v-else
                    class="w-full h-full bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center"
                  >
                    <span class="text-xl sm:text-2xl font-bold text-white">
                      {{ profileStore.initials }}
                    </span>
                  </div>
                </div>

                <!-- Uploading Spinner Overlay -->
                <div
                  v-if="avatarUploading"
                  class="absolute inset-0 rounded-full bg-black/40 flex items-center justify-center z-10"
                >
                  <svg class="animate-spin h-7 w-7 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                  </svg>
                </div>

                <label
                  v-if="!avatarUploading"
                  class="absolute -bottom-0.5 -right-0.5 w-6 h-6 bg-white rounded-full flex items-center justify-center cursor-pointer hover:bg-slate-50 transition-all shadow-sm border-2 border-white hover:scale-105 active:scale-95"
                  :class="{ 'ring-2 ring-offset-1 ring-indigo-300': avatarErrorMsg }"
                >
                  <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                  </svg>
                  <input
                    ref="avatarInputRef"
                    type="file"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    class="hidden"
                    @change="handleAvatarChange"
                  />
                </label>
              </div>

              <!-- Avatar Upload Error Toast -->
              <Transition
                enter-active-class="transform transition-all duration-300 ease-out"
                enter-from-class="translate-y-2 opacity-0"
                leave-active-class="transform transition-all duration-200 ease-in"
                leave-to-class="translate-y-2 opacity-0"
              >
                <div
                  v-if="avatarErrorMsg"
                  class="absolute left-1/2 -translate-x-1/2 mt-2 flex items-center gap-2 px-4 py-2 rounded-xl bg-red-50 border border-red-200 text-xs text-red-600 shadow-sm z-20 whitespace-nowrap"
                >
                  <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                  </svg>
                  <span>{{ avatarErrorMsg }}</span>
                  <button
                    type="button"
                    class="ml-1 flex-shrink-0 w-4 h-4 rounded hover:bg-red-100 flex items-center justify-center transition-colors"
                    @click="avatarErrorMsg = ''"
                  >
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </Transition>
          </div>

          <div class="text-center mt-2">
            <h1 class="text-base sm:text-lg md:text-xl font-bold text-slate-900">
              {{ profileStore.fullName }}
            </h1>

          </div>

          <div class="h-4"></div>
        </div>
      </div>

      <!-- Tab Navigation -->
      <div class="mt-8">
        <div class="border-b border-slate-200">
          <nav class="flex gap-0 -mb-px overflow-x-auto">
            <button
              v-for="tab in tabs"
              :key="tab.key"
              @click="activeTab = tab.key"
              class="relative px-4 sm:px-5 py-3 text-sm font-medium whitespace-nowrap transition-colors"
              :class="activeTab === tab.key
                ? 'text-indigo-600'
                : 'text-slate-500 hover:text-slate-700'"
            >
              {{ tab.label }}
              <span
                v-if="activeTab === tab.key"
                class="absolute bottom-0 left-0 right-0 h-0.5 bg-indigo-600 rounded-full"
              ></span>
            </button>
          </nav>
        </div>

        <div class="mt-6">
          <!-- ===== PROFILE TAB: Cards View with Edit Toggle ===== -->
          <div v-if="activeTab === 'profile'">
            <!-- Profile Info Cards (shown when NOT editing) -->
            <div v-if="!showEditForm">
              <!-- Personal Info Card (Improved) -->
              <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden mb-6">
                <div class="relative px-7 py-5 border-b border-slate-100 overflow-hidden">
                  <div class="absolute inset-0 bg-gradient-to-r from-indigo-50/40 via-white to-purple-50/30" />
                  <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-indigo-100/20 blur-2xl" />                  <div class="relative">
                    <h3 class="text-sm font-bold text-slate-900">Personal Information</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Your account details</p>
                  </div>
                </div>
                <div class="px-7 py-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                  <div class="bg-slate-50/60 rounded-2xl p-4 border border-slate-100/60">
                    <div class="flex items-center gap-2 text-indigo-500 mb-2">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                      </svg>
                      <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Full Name</p>
                    </div>
                    <p class="text-sm font-bold text-slate-800">{{ profileStore.fullName || 'N/A' }}</p>
                  </div>
                  <div class="bg-slate-50/60 rounded-2xl p-4 border border-slate-100/60">
                    <div class="flex items-center gap-2 text-indigo-500 mb-2">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                      </svg>
                      <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Email</p>
                    </div>
                    <p class="text-sm font-bold text-slate-800 truncate">{{ profileStore.profile.email || 'N/A' }}</p>
                  </div>
                  <div class="bg-slate-50/60 rounded-2xl p-4 border border-slate-100/60">
                    <div class="flex items-center gap-2 text-indigo-500 mb-2">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                      </svg>
                      <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Phone</p>
                    </div>
                    <p class="text-sm font-bold text-slate-800">{{ profileStore.profile.phone || 'N/A' }}</p>
                  </div>
                  <div class="bg-slate-50/60 rounded-2xl p-4 border border-slate-100/60">
                    <div class="flex items-center gap-2 text-indigo-500 mb-2">
                      <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                      </svg>
                      <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Role</p>
                    </div>
                    <p class="text-sm font-bold text-slate-800">{{ profileStore.profile.role || 'N/A' }}</p>
                  </div>
                </div>
                <div class="px-7 py-4 bg-slate-50/60 border-t border-slate-100 flex justify-start">
                  <button
                    @click="showEditForm = true"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition-colors"
                  >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit Profile
                  </button>
                </div>
              </div>
            </div>

            <!-- Edit Form (shown when editing) -->
            <Transition name="slide-fade">
              <div v-if="showEditForm">
                <div class="flex items-center justify-between mb-6">
                  <div class="flex items-center gap-2.5">
                    <button
                      @click="showEditForm = false"
                      class="p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all"
                    >
                      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                      </svg>
                    </button>
                    <div>
                      <h3 class="text-base font-semibold text-slate-900">Edit Profile</h3>
                      <p class="text-xs text-slate-500">Update your personal information</p>
                    </div>
                  </div>
                </div>
                <ProfileInfoTab
                  @close="showEditForm = false"
                />
              </div>
            </Transition>
          </div>

          <!-- ===== SECURITY TAB ===== -->
          <SecurityTab v-else-if="activeTab === 'security'" />

          <!-- ===== NOTIFICATIONS TAB ===== -->
          <div v-else-if="activeTab === 'notifications'" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-7 py-5 border-b border-slate-100">
              <h3 class="text-sm font-bold text-slate-900">Notification Settings</h3>
              <p class="text-xs text-slate-400 mt-0.5">Manage what updates you receive</p>
            </div>
            <div class="divide-y divide-slate-100">
              <div class="flex items-center justify-between px-7 py-4">
                <div>
                  <p class="text-sm font-medium text-slate-800">Email Notifications</p>
                  <p class="text-xs text-slate-400 mt-0.5">Receive updates via email</p>
                </div>
                <button @click="toggleEmailNotif" role="switch" :aria-checked="emailNotif"
                  class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                  :class="emailNotif ? 'bg-indigo-600' : 'bg-slate-200'">
                  <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200" :class="emailNotif ? 'translate-x-6' : 'translate-x-1'" />
                </button>
              </div>
              <div class="flex items-center justify-between px-7 py-4">
                <div>
                  <p class="text-sm font-medium text-slate-800">Push Notifications</p>
                  <p class="text-xs text-slate-400 mt-0.5">Receive push notifications in-app</p>
                </div>
                <button @click="togglePushNotif" role="switch" :aria-checked="pushNotif"
                  class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                  :class="pushNotif ? 'bg-indigo-600' : 'bg-slate-200'">
                  <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200" :class="pushNotif ? 'translate-x-6' : 'translate-x-1'" />
                </button>
              </div>
              <div class="flex items-center justify-between px-7 py-4">
                <div>
                  <p class="text-sm font-medium text-slate-800">SMS Alerts</p>
                  <p class="text-xs text-slate-400 mt-0.5">Get SMS alerts for important updates</p>
                </div>
                <button @click="toggleSmsNotif" role="switch" :aria-checked="smsNotif"
                  class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                  :class="smsNotif ? 'bg-indigo-600' : 'bg-slate-200'">
                  <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200" :class="smsNotif ? 'translate-x-6' : 'translate-x-1'" />
                </button>
              </div>
              <div class="flex items-center justify-between px-7 py-4">
                <div>
                  <p class="text-sm font-medium text-slate-800">Weekly Digest</p>
                  <p class="text-xs text-slate-400 mt-0.5">Receive a weekly summary of activity</p>
                </div>
                <button @click="toggleDigest" role="switch" :aria-checked="weeklyDigest"
                  class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                  :class="weeklyDigest ? 'bg-indigo-600' : 'bg-slate-200'">
                  <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200" :class="weeklyDigest ? 'translate-x-6' : 'translate-x-1'" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from "vue";
import { useProfileStore } from "../store";
import EmptyState from "../../../components/ui/EmptyState.vue";
import ProfileInfoTab from "../components/ProfileInfoTab.vue";
import SecurityTab from "../components/SecurityTab.vue";

const profileStore = useProfileStore();
const activeTab = ref("profile");
const avatarInputRef = ref<HTMLInputElement | null>(null);
const coverInputRef = ref<HTMLInputElement | null>(null);
const avatarPreview = ref<string | null>(null);
const coverPreview = ref<string | null>(null);
const avatarUploading = ref(false);
const avatarErrorMsg = ref("");
const avatarSuccessFlash = ref(false);

// Allowed image types for avatar upload
const ALLOWED_AVATAR_TYPES = ["image/jpeg", "image/png", "image/gif", "image/webp"];
const MAX_AVATAR_SIZE = 5 * 1024 * 1024; // 5MB

const tabs = [
  { key: "profile", label: "Profile Information" },
  { key: "security", label: "Security" },
  { key: "notifications", label: "Notifications" },
];

// Toggle between cards view and edit form
const showEditForm = ref(false);

// Notification toggles
const emailNotif = ref(true);
const pushNotif = ref(true);
const smsNotif = ref(false);
const weeklyDigest = ref(true);

function toggleEmailNotif() { emailNotif.value = !emailNotif.value; }
function togglePushNotif() { pushNotif.value = !pushNotif.value; }
function toggleSmsNotif() { smsNotif.value = !smsNotif.value; }
function toggleDigest() { weeklyDigest.value = !weeklyDigest.value; }

onMounted(() => {
  profileStore.fetchProfile();
});

function handleCoverChange(e: Event) {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (!file) return;
  const reader = new FileReader();
  reader.onload = (ev) => {
    coverPreview.value = ev.target?.result as string;
  };
  reader.readAsDataURL(file);
  profileStore.uploadCover(file);
  if (target) target.value = "";
}

async function handleAvatarChange(e: Event) {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (!file) return;

  // Reset states
  avatarErrorMsg.value = "";

  // Validate file type
  if (!ALLOWED_AVATAR_TYPES.includes(file.type)) {
    avatarErrorMsg.value = "Please upload a JPG, PNG, GIF, or WebP image.";
    if (target) target.value = "";
    return;
  }

  // Validate file size (5MB max)
  if (file.size > MAX_AVATAR_SIZE) {
    avatarErrorMsg.value = "Image must be less than 5MB.";
    if (target) target.value = "";
    return;
  }

  // Show local preview immediately
  const reader = new FileReader();
  reader.onload = (ev) => {
    avatarPreview.value = ev.target?.result as string;
  };
  reader.readAsDataURL(file);

  // Upload to server
  avatarUploading.value = true;
  try {
    await profileStore.uploadAvatar(file);
    // Success flash
    avatarSuccessFlash.value = true;
    setTimeout(() => {
      avatarSuccessFlash.value = false;
    }, 1500);
  } catch {
    avatarErrorMsg.value = "Failed to upload avatar. Please try again.";
    // Revert to the stored avatar URL on failure
    avatarPreview.value = null;
  } finally {
    avatarUploading.value = false;
    if (target) target.value = "";
  }
}
</script>

<style scoped>
.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}
.slide-fade-leave-active {
  transition: all 0.2s ease-in;
}
.slide-fade-enter-from {
  transform: translateY(12px);
  opacity: 0;
}
.slide-fade-leave-to {
  transform: translateY(-8px);
  opacity: 0;
}
</style>
