<template>
  <div class="space-y-6 animate-page-fade-in">
    <!-- Back button -->
    <button
      @click="router.back()"
      class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors"
    >
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
      </svg>
      Back to Activities
    </button>

    <!-- Loading -->
    <div v-if="loading" class="flex items-center justify-center py-20">
      <div class="relative">
        <div class="w-14 h-14 border-4 border-blue-100 rounded-full"></div>
        <div class="absolute inset-0 w-14 h-14 border-4 border-transparent border-t-blue-500 rounded-full animate-spin"></div>
      </div>
      <span class="ml-4 text-sm font-medium text-slate-500">Loading partner...</span>
    </div>

    <!-- Not found -->
    <div v-else-if="!partner" class="text-center py-20">
      <p class="text-lg font-semibold text-slate-500">Partner not found</p>
    </div>

    <!-- Content -->
    <template v-else>
      <!-- Partner Header Card -->
      <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-6">
          <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-xl bg-white/20 flex items-center justify-center text-white text-2xl font-bold shrink-0 overflow-hidden shadow-sm">
              <img
                v-if="partner.avatarUrl && !brokenImage"
                :src="partner.avatarUrl"
                :alt="partner.name"
                class="w-full h-full object-cover"
                @error="brokenImage = true"
              />
              <span v-else>{{ initials }}</span>
            </div>
            <div class="text-white">
              <h1 class="text-2xl font-bold">{{ partner.name }}</h1>
              <p class="text-blue-100 text-sm mt-0.5">{{ partner.sector }}</p>
            </div>
            <div class="ml-auto">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium ring-1 ring-inset ring-white/30 bg-white/15 text-white">
                {{ partner.status }}
              </span>
            </div>
          </div>
        </div>

        <!-- Partner Info Grid -->
        <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-medium text-slate-400 tracking-wider">Industry</p>
            <p class="text-sm font-semibold text-slate-800 mt-1">{{ partner.industry || 'N/A' }}</p>
          </div>
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-medium text-slate-400 tracking-wider">Email</p>
            <p class="text-sm font-semibold text-slate-800 mt-1 truncate">{{ partner.email || 'N/A' }}</p>
          </div>
          <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs font-medium text-slate-400 tracking-wider">Phone number</p>
            <p class="text-sm font-semibold text-slate-800 mt-1">{{ partner.phone || 'N/A' }}</p>
          </div>
        </div>
      </div>

      <!-- Activities Section -->
      <div>
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-bold text-slate-900">Activities</h2>
          <div class="flex items-center gap-3">
            <button
              @click="openCreateModal"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold rounded-xl bg-blue-600 text-white hover:bg-blue-700 active:scale-[0.97] transition-all shadow-sm"
            >
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
              Create activity
            </button>
          </div>
        </div>

        <!-- Empty -->
        <div v-if="partnerActivities.length === 0" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm py-16 text-center">
          <svg class="w-12 h-12 text-slate-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456Z" />
          </svg>
          <p class="text-sm text-slate-500 mt-3">No activities for this partner yet.</p>
        </div>

        <!-- Activity Cards -->
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
          <div
            v-for="act in sortedActivities"
            :key="act.id"
            class="group bg-white rounded-2xl border border-slate-200/70 shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 overflow-hidden flex flex-col"
          >
            <div class="h-1.5 shrink-0" :class="accentClass(act.activity_type[0])"></div>
            <div class="flex-1 p-5 flex flex-col">
              <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0" :class="iconBgClass(act.activity_type[0])">
                  <svg class="w-5 h-5" :class="iconColorClass(act.activity_type[0])" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex items-center gap-2 flex-wrap">
                    <span
                      v-for="t in act.activity_type.slice(0, 2)"
                      :key="t"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold shadow-sm"
                      :class="typeBadgeClass(t)"
                    >
                      {{ t }}
                    </span>
                    <span v-if="act.activity_type.length > 2" class="text-xs font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">+{{ act.activity_type.length - 2 }}</span>
                  </div>
                </div>
              </div>
              <div class="text-sm text-slate-700 mt-3 leading-relaxed line-clamp-3 flex-1 [&_p]:my-0 [&_p]:leading-relaxed [&_*]:inline" v-html="act.description || 'No description'"></div>
              <div class="flex flex-wrap items-center gap-3 mt-3 pt-3 border-t border-slate-100 text-xs text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                  </svg>
                  {{ act.location }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25" />
                  </svg>
                  {{ formatDate(act.activity_date) }}
                </span>
              </div>
              <div class="flex items-center justify-end gap-1.5 mt-3 pt-3 border-t border-slate-100">
                <!-- Notes button stays visible -->
                <button
                  @click="openNoteModal(act)"
                  class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-medium rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 active:scale-[0.95] transition-all shadow-sm"
                >
                  <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z" />
                  </svg>
                  <span>Notes</span>
                  <span
                    v-if="getNoteCount(act.id) > 0"
                    class="ml-0.5 min-w-[16px] h-4 px-1 rounded-full bg-white/20 text-white text-[9px] font-bold inline-flex items-center justify-center leading-none"
                  >
                    {{ getNoteCount(act.id) }}
                  </span>
                </button>
                <!-- Kebab Menu -->
                <div class="relative">
                  <button
                    @click.stop="toggleMenu(act.id, $event)"
                    class="w-7 h-7 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all"
                  >
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                      <circle cx="12" cy="5" r="1.5" />
                      <circle cx="12" cy="12" r="1.5" />
                      <circle cx="12" cy="19" r="1.5" />
                    </svg>
                  </button>
                  <Teleport to="body">
                    <div
                      v-if="openMenuId === act.id"
                      @click.stop
                      :style="{ position: 'fixed', top: menuTop + 'px', left: menuLeft + 'px', zIndex: 9999 }"
                      class="w-44 rounded-xl bg-white border border-slate-200 shadow-lg py-1 overflow-hidden"
                    >
                      <!-- Edit -->
                      <button
                        @click="closeMenu(); openEditModal(act)"
                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                      >
                        <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                        Edit
                      </button>
                      <!-- Duplicate -->
                      <button
                        @click="closeMenu(); openDuplicateModal(act)"
                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                      >
                        <svg class="w-4 h-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.75c-.621 0-1.125.504-1.125 1.125v6.75m7.5 10.376H9.75a1.125 1.125 0 0 1-1.125-1.125v-6.75m7.5 0v3.375m0-3.375h-7.5" />
                        </svg>
                        Duplicate
                      </button>
                      <!-- Divider -->
                      <div class="my-1 border-t border-slate-100"></div>
                      <!-- Delete -->
                      <button
                        @click="closeMenu(); confirmDeleteActivity(act)"
                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        Delete
                      </button>
                    </div>
                  </Teleport>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

    <!-- Note Modal -->
    <ActivityNoteModal
      :visible="noteModalVisible"
      :activity="noteActivity"
      @close="closeNoteModal"
    />

    <!-- Create Activity Modal -->
    <ActivityFormModal
      :visible="createModalVisible"
      :editing="false"
      :activity="null"
      :partners="[partner].filter(Boolean) as any[]"
      :type-options="typeOptions"
      :saving="saving"
      :pre-selected-partner-id="partner?.dbId ?? null"
      @close="closeCreateModal"
      @save="handleCreate"
    />

    <!-- Edit Activity Modal -->
    <ActivityFormModal
      :visible="editModalVisible"
      :editing="true"
      :activity="editingActivity"
      :partners="[partner].filter(Boolean) as any[]"
      :type-options="typeOptions"
      :saving="savingEdit"
      :pre-selected-partner-id="partner?.dbId ?? null"
      @close="closeEditModal"
      @save="handleEdit"
    />

    <!-- Duplicate Activity Modal -->
    <ActivityFormModal
      :visible="duplicateModalVisible"
      :editing="true"
      :activity="duplicatingActivity"
      :partners="[partner].filter(Boolean) as any[]"
      :type-options="typeOptions"
      :saving="savingDuplicate"
      :pre-selected-partner-id="partner?.dbId ?? null"
      @close="closeDuplicateModal"
      @save="handleDuplicate"
    />

    <!-- Delete Confirmation Modal -->
    <ActivityDeleteConfirm
      :visible="deleteConfirmVisible"
      :activity="deletingActivity"
      @close="closeDeleteConfirm"
      @confirm="executeDeleteActivity"
    />

    <!-- Toast -->
    <Transition name="toast-slide">
      <div
        v-if="toast.show"
        class="fixed top-4 right-4 z-[60] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-lg backdrop-blur-sm transition-all duration-300"
        :class="toast.type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'"
      >
        <svg v-if="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
        <svg v-else class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-sm font-medium">{{ toast.message }}</p>
        <button @click="toast.show = false" class="ml-2 p-1 rounded-md hover:bg-white/10 transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, reactive, onMounted, onUnmounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { usePartnerStore } from '../../partners/store'
import { useActivityStore } from '../store'
import type { ActivityData } from '../api/activity.api'
import type { Partner } from '../../partners/data/partners'
import ActivityNoteModal from '../components/ActivityNoteModal.vue'
import ActivityDeleteConfirm from '../components/ActivityDeleteConfirm.vue'
import ActivityFormModal from '../components/ActivityFormModal.vue'
import type { CreateActivityPayload } from '../api/activity.api'

const props = defineProps<{
  id: string
}>()

const route = useRoute()
const router = useRouter()
const partnerStore = usePartnerStore()
const activityStore = useActivityStore()

const brokenImage = ref(false)
const loading = ref(true)
const partner = computed<Partner | undefined>(() => {
  return partnerStore.partners.find(p => p.dbId === Number(props.id))
})

const initials = computed(() => {
  if (!partner.value) return '?'
  return partner.value.name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2) || '?'
})

const partnerActivities = computed<ActivityData[]>(() => {
  const pid = Number(props.id)
  return activityStore.activities.filter(a => a.partner_id === pid)
})

const sortedActivities = computed(() => {
  return [...partnerActivities.value].sort((a, b) => new Date(b.created_at).getTime() - new Date(a.created_at).getTime())
})

// ─── Activity Type Options ──────────────────────────────
const typeOptions: string[] = [
  'Workshop', 'Company Visit', 'Meeting', 'Internship', 'Career Talk',
  'Career Fair', 'External Workshop', 'Bootcamp', 'Mock Interview',
  'Technical Training', 'Mentorship Session', 'Recruitment Event',
  'Networking Event', 'Scholarship Award', 'Student Competition/Hackathon',
  'Industry Project', 'CSR Activity', 'Graduation Event',
  'Proposal Development', 'Volunteer Activity', 'Alumni Sharing Session',
  'Donor Visit', 'Job Placement Support',
]
const saving = ref(false)
const createModalVisible = ref(false)

function openCreateModal() {
  createModalVisible.value = true
}

function closeCreateModal() {
  createModalVisible.value = false
}

async function handleCreate(payload: Record<string, any>) {
  saving.value = true
  try {
    const ok = await activityStore.createActivity(payload as CreateActivityPayload)
    if (ok) {
      showToast('success', 'Activity created successfully.')
      closeCreateModal()
    } else {
      showToast('error', activityStore.error || 'Failed to create activity.')
      activityStore.clearError()
    }
  } catch {
    showToast('error', 'Failed to save activity.')
  } finally {
    saving.value = false
  }
}

// ─── Edit Modal ──────────────────────────────────────────
const savingEdit = ref(false)
const editModalVisible = ref(false)
const editingActivity = ref<ActivityData | null>(null)

function openEditModal(act: ActivityData) {
  editingActivity.value = act
  editModalVisible.value = true
}

function closeEditModal() {
  editModalVisible.value = false
  editingActivity.value = null
}

async function handleEdit(payload: Record<string, any>) {
  if (!editingActivity.value) return

  savingEdit.value = true
  try {
    const ok = await activityStore.updateActivity(editingActivity.value.id, payload as CreateActivityPayload)
    if (ok) {
      showToast('success', 'Activity updated successfully.')
      closeEditModal()
    } else {
      showToast('error', activityStore.error || 'Failed to update activity.')
      activityStore.clearError()
    }
  } catch {
    showToast('error', 'Failed to update activity.')
  } finally {
    savingEdit.value = false
  }
}

// ─── Toast ──────────────────────────────────────────────
const toast = reactive({ show: false, type: 'success' as 'success' | 'error', message: '' })
let toastTimer: ReturnType<typeof setTimeout> | null = null

function showToast(type: 'success' | 'error', message: string) {
  if (toastTimer) clearTimeout(toastTimer)
  toast.type = type
  toast.message = message
  toast.show = true
  toastTimer = setTimeout(() => { toast.show = false }, 3500)
}

// ─── Note Modal ─────────────────────────────────────────
const noteModalVisible = ref(false)
const noteActivity = ref<ActivityData | null>(null)

function openNoteModal(act: ActivityData) {
  noteActivity.value = act
  noteModalVisible.value = true
}

function closeNoteModal() {
  noteModalVisible.value = false
  noteActivity.value = null
}

// ─── Delete ────────────────────────────────────────────
const deleteConfirmVisible = ref(false)
const deletingActivity = ref<ActivityData | null>(null)

function confirmDeleteActivity(act: ActivityData) {
  deletingActivity.value = act
  deleteConfirmVisible.value = true
}

function closeDeleteConfirm() {
  deleteConfirmVisible.value = false
  deletingActivity.value = null
}

async function executeDeleteActivity() {
  if (!deletingActivity.value) return
  const ok = await activityStore.removeActivity(deletingActivity.value.id)
  deleteConfirmVisible.value = false
  deletingActivity.value = null
  if (ok) {
    showToast('success', 'Activity deleted successfully.')
  } else {
    showToast('error', 'Failed to delete activity.')
  }
}

// ─── Kebab Menu ──────────────────────────────────────────
const openMenuId = ref<number | null>(null)
const menuTop = ref(0)
const menuLeft = ref(0)

function toggleMenu(id: number, event: MouseEvent) {
  if (openMenuId.value === id) {
    openMenuId.value = null
    return
  }
  const rect = (event.currentTarget as HTMLElement).getBoundingClientRect()
  menuTop.value = rect.bottom + 4
  menuLeft.value = Math.min(rect.right - 176, window.innerWidth - 196)
  openMenuId.value = id
}

function closeMenu() {
  openMenuId.value = null
}

function handleClickOutside() {
  if (openMenuId.value !== null) {
    closeMenu()
  }
}

// ─── Duplicate Modal ─────────────────────────────────────
const savingDuplicate = ref(false)
const duplicateModalVisible = ref(false)
const duplicatingActivity = ref<ActivityData | null>(null)

function openDuplicateModal(act: ActivityData) {
  duplicatingActivity.value = act
  duplicateModalVisible.value = true
}

function closeDuplicateModal() {
  duplicateModalVisible.value = false
  duplicatingActivity.value = null
}

async function handleDuplicate(payload: Record<string, any>) {
  savingDuplicate.value = true
  try {
    const ok = await activityStore.createActivity(payload as CreateActivityPayload)
    if (ok) {
      showToast('success', 'Activity duplicated successfully.')
      closeDuplicateModal()
    } else {
      showToast('error', activityStore.error || 'Failed to duplicate activity.')
      activityStore.clearError()
    }
  } catch {
    showToast('error', 'Failed to duplicate activity.')
  } finally {
    savingDuplicate.value = false
  }
}

// ─── Note Count Helper ───────────────────────────────────
function getNoteCount(activityId: number): number {
  return activityStore.getNotesByActivityId(activityId).length
}

// ─── Helpers ────────────────────────────────────────────
function formatDate(dateStr: string | null | undefined): string {
  if (!dateStr) return '—'
  const date = new Date(dateStr + (dateStr.includes('T') ? '' : 'T00:00:00'))
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

function typeBadgeClass(type: string): string {
  switch (type) {
    case 'Workshop':
    case 'External Workshop':
    case 'Bootcamp':
      return 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50'
    case 'Meeting':
    case 'Mentorship Session':
    case 'Networking Event':
    case 'Alumni Sharing Session':
      return 'bg-purple-50 text-purple-700 ring-1 ring-purple-200/50'
    case 'Company Visit':
    case 'Donor Visit':
      return 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50'
    case 'Career Talk':
    case 'Career Fair':
    case 'Mock Interview':
    case 'Recruitment Event':
    case 'Job Placement Support':
      return 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50'
    case 'Technical Training':
    case 'Internship':
      return 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200/50'
    case 'Scholarship Award':
    case 'Student Competition/Hackathon':
    case 'Graduation Event':
      return 'bg-orange-50 text-orange-700 ring-1 ring-orange-200/50'
    case 'Industry Project':
    case 'Proposal Development':
      return 'bg-teal-50 text-teal-700 ring-1 ring-teal-200/50'
    case 'CSR Activity':
    case 'Volunteer Activity':
      return 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/50'
    default:
      return 'bg-slate-50 text-slate-700 ring-1 ring-slate-200/50'
  }
}

function getTypeColor(type: string): string {
  switch (type) {
    case 'Workshop': case 'External Workshop': case 'Bootcamp': return 'amber'
    case 'Meeting': case 'Mentorship Session': case 'Networking Event': case 'Alumni Sharing Session': return 'purple'
    case 'Company Visit': case 'Donor Visit': return 'emerald'
    case 'Career Talk': case 'Career Fair': case 'Mock Interview': case 'Recruitment Event': case 'Job Placement Support': return 'blue'
    case 'Technical Training': case 'Internship': return 'indigo'
    case 'Scholarship Award': case 'Student Competition/Hackathon': case 'Graduation Event': return 'orange'
    case 'Industry Project': case 'Proposal Development': return 'teal'
    case 'CSR Activity': case 'Volunteer Activity': return 'rose'
    default: return 'slate'
  }
}

const accentMap: Record<string, string> = {
  amber: 'bg-amber-500', purple: 'bg-purple-500', emerald: 'bg-emerald-500',
  blue: 'bg-blue-500', indigo: 'bg-indigo-500', orange: 'bg-orange-500',
  teal: 'bg-teal-500', rose: 'bg-rose-500', slate: 'bg-slate-400',
}

const iconBgMap: Record<string, string> = {
  amber: 'bg-amber-50', purple: 'bg-purple-50', emerald: 'bg-emerald-50',
  blue: 'bg-blue-50', indigo: 'bg-indigo-50', orange: 'bg-orange-50',
  teal: 'bg-teal-50', rose: 'bg-rose-50', slate: 'bg-slate-50',
}

const iconColorMap: Record<string, string> = {
  amber: 'text-amber-600', purple: 'text-purple-600', emerald: 'text-emerald-600',
  blue: 'text-blue-600', indigo: 'text-indigo-600', orange: 'text-orange-600',
  teal: 'text-teal-600', rose: 'text-rose-600', slate: 'text-slate-500',
}

function accentClass(type: string): string {
  return accentMap[getTypeColor(type)] || accentMap.slate
}

function iconBgClass(type: string): string {
  return iconBgMap[getTypeColor(type)] || iconBgMap.slate
}

function iconColorClass(type: string): string {
  return iconColorMap[getTypeColor(type)] || iconColorMap.slate
}

onMounted(async () => {
  document.addEventListener('click', handleClickOutside)
  if (partnerStore.partners.length === 0) {
    await partnerStore.loadPartners()
  }
  if (activityStore.activities.length === 0) {
    await activityStore.loadActivities()
    if (activityStore.activities.length === 0) {
      activityStore.loadSeedData()
    }
  }
  // Load notes for all partner activities
  if (activityStore.activities.length > 0) {
    const activityIds = [...new Set(activityStore.activities
      .filter(a => a.partner_id === Number(props.id))
      .map(a => a.id)
    )]
    Promise.all(activityIds.map(id =>
      activityStore.loadNotes(id).catch(() => {})
    ))
  }
  loading.value = false
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
.toast-slide-enter-active { transition: all 0.3s ease-out; }
.toast-slide-leave-active { transition: all 0.15s ease-in; }
.toast-slide-enter-from { opacity: 0; transform: translateY(-20px); }
.toast-slide-leave-to { opacity: 0; transform: translateY(-20px); }
</style>
