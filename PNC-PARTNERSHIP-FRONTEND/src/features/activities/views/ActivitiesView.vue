<template>
  <div class="space-y-6 animate-page-fade-in">
    <!-- Header -->
    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Activities</h1>

    <!-- Loading -->
    <div v-if="partnerStore.loading" class="flex items-center justify-center py-20">
      <div class="relative">
        <div class="w-14 h-14 border-4 border-blue-100 rounded-full"></div>
        <div class="absolute inset-0 w-14 h-14 border-4 border-transparent border-t-blue-500 rounded-full animate-spin"></div>
      </div>
      <span class="ml-4 text-sm font-medium text-slate-500">Loading partners...</span>
    </div>

    <!-- Error -->
    <div v-else-if="partnerStore.error" class="bg-red-50/80 backdrop-blur-sm border border-red-200/80 rounded-2xl p-5 flex items-start gap-3">
      <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        </svg>
      </div>
      <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-red-800">Failed to load partners</p>
        <p class="text-sm text-red-600 mt-1">{{ partnerStore.error }}</p>
      </div>
      <button @click="loadData"
        class="shrink-0 px-4 py-2 text-sm font-medium rounded-xl bg-red-100 text-red-700 hover:bg-red-200 transition-colors">
        Retry
      </button>
    </div>

    <!-- Main Content -->
    <template v-else>
      <!-- Top Partner Rankings + KPI Cards -->
      <TopPartnerActivitiesChart
        :activities="activityStore.activities"
        :partners="partnerStore.partners"
      />

      <!-- Toolbar -->
      <ActivityToolbar
        :search-query="query"
        :status-filter="statusFilter"
        :status-options="statusOptions"
        :activity-type-filter="activityTypeFilter"
        :activity-type-options="activityTypeOptions"
        @update:search-query="query = $event"
        @update:status-filter="statusFilter = $event"
        @update:activity-type-filter="activityTypeFilter = $event"
        @clear-filters="clearFilters"
      />

      <!-- Empty state -->
      <div
        v-if="partnerStore.partners.length === 0"
        class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden"
      >
        <div class="px-6 py-4 border-b border-slate-100">
          <h2 class="text-lg font-semibold text-slate-900">Partners</h2>
        </div>
        <div class="px-6 py-16 text-center">
          <div class="max-w-md mx-auto space-y-5">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto">
              <svg class="w-8 h-8 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
              </svg>
            </div>
            <div>
              <p class="text-lg font-semibold text-slate-800">No partners available</p>
              <p class="text-sm text-slate-500 mt-1.5">Add partners from the Partnerships page to start creating activities.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Partners Table -->
      <div v-else>
        <ActivityTable
          :partners="paginatedPartners"
          :activities="activityStore.activities"
          :pagination="pagination"
          :per-page="pageSize"
          :empty-message="emptyMessage"
          @view="onViewPartner"
          @create-activity="onCreateActivity"
          @page-change="page = $event"
          @per-page-change="handlePerPageChange"
        />
      </div>
    </template>



    <!-- Create Activity Modal -->
    <ActivityFormModal
      :visible="formModalVisible"
      :editing="false"
      :activity="null"
      :partners="[selectedPartner].filter(Boolean) as any[]"
      :type-options="typeOptions"
      :saving="saving"
      :pre-selected-partner-id="selectedPartner?.dbId ?? null"
      @close="closeFormModal"
      @save="handleSave"
    />

    <!-- Success Toast -->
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
import { ref, computed, reactive, watch, onMounted } from 'vue'
import { usePartnerStore } from '../../partners/store'
import { useActivityStore } from '../store'
import type { Partner } from '../../partners/data/partners'
import type { CreateActivityPayload } from '../api/activity.api'
import { displayStatus as computeDisplayStatus } from '../utils'
import apiClient from '../../../services/api'

import ActivityToolbar from '../components/ActivityToolbar.vue'
import ActivityTable from '../components/ActivityTable.vue'
import ActivityFormModal from '../components/ActivityFormModal.vue'
import TopPartnerActivitiesChart from '../components/TopPartnerActivitiesChart.vue'

const partnerStore = usePartnerStore()
const activityStore = useActivityStore()

const page = ref(1)
const pageSize = ref(10)
const query = ref('')
const statusFilter = ref('')
const activityTypeFilter = ref('')
const saving = ref(false)

const statusOptions = ['Active', 'Inactive', 'Expiring', 'Expired']

const typeOptions: string[] = [
  'Workshop', 'Company Visit', 'Meeting', 'Internship', 'Career Talk',
  'Career Fair', 'External Workshop', 'Bootcamp', 'Mock Interview',
  'Technical Training', 'Mentorship Session', 'Recruitment Event',
  'Networking Event', 'Scholarship Award', 'Student Competition/Hackathon',
  'Industry Project', 'CSR Activity', 'Graduation Event',
  'Proposal Development', 'Volunteer Activity', 'Alumni Sharing Session',
  'Donor Visit', 'Job Placement Support',
]

// ─── Computed ──────────────────────────────────────────
const activityTypeOptions = computed(() => {
  return [...new Set(activityStore.activities
    .flatMap(a => a.activity_type)
  )].sort()
})

const filteredPartners = computed(() => {
  const q = query.value.trim().toLowerCase()
  const sf = statusFilter.value
  const af = activityTypeFilter.value
  return partnerStore.partners.filter(p => {
    if (sf && computeDisplayStatus(p) !== sf) return false
    if (af) {
      const hasActivity = activityStore.activities.some(a =>
        a.partner_id === p.dbId && a.activity_type.includes(af)
      )
      if (!hasActivity) return false
    }
    if (!q) return true
    return p.name.toLowerCase().includes(q)
      || p.sector.toLowerCase().includes(q)
      || p.industry.toLowerCase().includes(q)
  })
})

const totalPages = computed(() => Math.ceil(filteredPartners.value.length / pageSize.value))

const paginatedPartners = computed(() => {
  const start = (page.value - 1) * pageSize.value
  return filteredPartners.value.slice(start, start + pageSize.value)
})

const pagination = computed(() => ({
  currentPage: page.value,
  lastPage: totalPages.value,
  pageSize: pageSize.value,
  total: filteredPartners.value.length,
}))

const emptyMessage = computed(() => {
  if (query.value || statusFilter.value || activityTypeFilter.value) {
    return 'No partners match your filters.'
  }
  return 'No partners available.'
})

// ─── Watch ──────────────────────────────────────────────
watch([query, statusFilter, activityTypeFilter], () => { page.value = 1 })
watch(pageSize, () => { page.value = 1 })

// ─── Helper Functions ──────────────────────────────────
function clearFilters() {
  query.value = ''
  statusFilter.value = ''
  activityTypeFilter.value = ''
  page.value = 1
}

function handlePerPageChange(count: number) {
  pageSize.value = count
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

// ─── View Partner Detail Page ──────────────────────────
import { useRouter } from 'vue-router'

const router = useRouter()

function onViewPartner(p: Partner) {
  router.push({ name: 'PartnerDetail', params: { id: p.dbId } })
}

// ─── Create Activity Modal ────────────────────────────
const formModalVisible = ref(false)
const selectedPartner = ref<Partner | null>(null)

function onCreateActivity(p: Partner) {
  selectedPartner.value = p
  formModalVisible.value = true
}

function closeFormModal() {
  formModalVisible.value = false
  selectedPartner.value = null
}

async function handleSave(payload: Record<string, any>) {
  saving.value = true
  try {
    const ok = await activityStore.createActivity(payload as CreateActivityPayload)
    if (ok) {
      showToast('success', 'Activity created successfully.')
      closeFormModal()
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

function loadData() {
  partnerStore.loadPartners()
  activityStore.loadActivities()
  // Fallback to seed data if API is unavailable
  setTimeout(() => {
    if (activityStore.activities.length === 0) {
      activityStore.loadSeedData()
    }
  }, 2000)
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.toast-slide-enter-active { transition: all 0.3s ease-out; }
.toast-slide-leave-active { transition: all 0.15s ease-in; }
.toast-slide-enter-from { opacity: 0; transform: translateY(-20px); }
.toast-slide-leave-to { opacity: 0; transform: translateY(-20px); }
</style>
