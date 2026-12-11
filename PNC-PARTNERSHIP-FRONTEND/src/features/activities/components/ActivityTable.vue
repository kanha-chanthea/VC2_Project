<template>
  <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full min-w-[700px]">
        <thead>
          <tr class="bg-gradient-to-r from-blue-50 to-indigo-50/80 border-b border-blue-100">
            <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Partner Name</th>
            <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Industry</th>
            <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Sector</th>
            <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Activities</th>
            <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Status</th>
            <th class="text-center px-6 py-4 text-sm font-semibold text-blue-700">Actions</th>
          </tr>
        </thead>
        <tbody v-if="partners.length > 0" class="divide-y divide-slate-100/80">
          <tr
            v-for="(p, index) in partners"
            :key="p.dbId"
            class="group transition-all duration-150"
            :class="[
              index % 2 === 0 ? 'bg-white' : 'bg-slate-50/40',
              'hover:bg-blue-50/40'
            ]"
          >
            <td class="px-4 py-4 truncate max-w-0 min-w-0">
              <div class="text-sm font-medium text-slate-800 truncate">{{ p.name }}</div>
            </td>
            <td class="px-4 py-4 text-sm text-slate-600 truncate max-w-0 min-w-0">{{ p.industry }}</td>
            <td class="px-4 py-4 text-sm text-slate-600 truncate max-w-0 min-w-0">{{ p.sector }}</td>
            <td class="px-4 py-4">
              <div class="flex flex-wrap gap-1">
                <!-- Show up to 4 activities -->
                <span
                  v-for="act in getPartnerActivities(p).slice(0, 4)"
                  :key="act.id"
                  class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium"
                  :class="typeBadgeClass(act.activity_type[0])"
                >
                  {{ act.activity_type[0] }}
                </span>
                <!-- '+X see more' badge when more than 4 -->
                <span
                  v-if="getPartnerActivities(p).length > 4"
                  @click.stop="$emit('view', p)"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500 cursor-pointer hover:bg-slate-200 hover:text-slate-700 transition-all"
                  title="View all activities"
                >
                  +{{ getPartnerActivities(p).length - 4 }} see more
                </span>
                <span v-if="getPartnerActivities(p).length === 0" class="text-xs text-slate-400">N/A</span>
              </div>
            </td>
            <td class="px-4 py-4">
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset"
                :class="statusClass(displayStatus(p))"
              >
                {{ displayStatus(p) }}
              </span>
            </td>
            <td class="px-2 py-2 text-center">
              <div class="relative inline-block text-left">
                <button
                  @click.stop="toggleMenu(p.dbId, $event)"
                  class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all"
                >
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="5" r="1.5" />
                    <circle cx="12" cy="12" r="1.5" />
                    <circle cx="12" cy="19" r="1.5" />
                  </svg>
                </button>
                <Teleport to="body">
                  <div
                    v-if="openMenuId === p.dbId"
                    @click.stop
                    :style="{ position: 'fixed', top: menuTop + 'px', left: menuLeft + 'px', zIndex: 9999 }"
                    class="w-44 rounded-xl bg-white border border-slate-200 shadow-lg py-1"
                  >
                    <button
                      @click="closeMenu(); $emit('view', p)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                      View Details
                    </button>
                    <button
                      @click="closeMenu(); $emit('create-activity', p)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                      </svg>
                      Create Activity
                    </button>
                  </div>
                </Teleport>
              </div>
            </td>
          </tr>
        </tbody>
        <tbody v-else>
          <tr>
            <td colspan="6" class="px-6 py-16 text-center">
              <div class="flex flex-col items-center gap-2">
                <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
                <p class="text-sm font-medium text-slate-500">{{ emptyMessage }}</p>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div v-if="pagination.lastPage > 1" class="px-6 py-4 border-t border-slate-100">
      <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-sm text-gray-500 leading-8">
          Showing
          <span class="font-semibold text-gray-700">{{
            pagination.total ? (pagination.currentPage - 1) * perPage + 1 : 0
          }}</span>
          <span class="mx-1">&ndash;</span>
          <span class="font-semibold text-gray-700">{{
            Math.min(pagination.currentPage * perPage, pagination.total)
          }}</span>
          of
          <span class="font-semibold text-gray-700">{{ pagination.total }}</span>
          partners
        </p>

        <div class="flex items-center gap-3">
          <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 whitespace-nowrap">Rows:</label>
            <select
              :value="perPage"
              @change="$emit('per-page-change', Number(($event.target as HTMLSelectElement).value))"
              class="w-[70px] border border-gray-200 rounded-lg px-2.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all duration-200 appearance-none"
            >
              <option :value="10">10</option>
              <option :value="25">25</option>
              <option :value="50">50</option>
              <option :value="100">100</option>
            </select>
          </div>

          <div class="flex items-center gap-1">
            <button
              :disabled="pagination.currentPage <= 1"
              @click="$emit('page-change', 1)"
              class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed enabled:hover:bg-blue-50 enabled:hover:text-blue-600"
              :class="pagination.currentPage <= 1 ? 'text-gray-300' : 'text-gray-500 cursor-pointer'"
              title="First page"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5" />
              </svg>
            </button>
            <button
              :disabled="pagination.currentPage <= 1"
              @click="$emit('page-change', pagination.currentPage - 1)"
              class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed enabled:hover:bg-blue-50 enabled:hover:text-blue-600"
              :class="pagination.currentPage <= 1 ? 'text-gray-300' : 'text-gray-500 cursor-pointer'"
              title="Previous page"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
              </svg>
            </button>
            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-semibold shadow-md shadow-blue-200">
              {{ pagination.currentPage }}
            </span>
            <button
              :disabled="pagination.currentPage >= pagination.lastPage"
              @click="$emit('page-change', pagination.currentPage + 1)"
              class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed enabled:hover:bg-blue-50 enabled:hover:text-blue-600"
              :class="pagination.currentPage >= pagination.lastPage ? 'text-gray-300' : 'text-gray-500 cursor-pointer'"
              title="Next page"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
              </svg>
            </button>
            <button
              :disabled="pagination.currentPage >= pagination.lastPage"
              @click="$emit('page-change', pagination.lastPage)"
              class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed enabled:hover:bg-blue-50 enabled:hover:text-blue-600"
              :class="pagination.currentPage >= pagination.lastPage ? 'text-gray-300' : 'text-gray-500 cursor-pointer'"
              title="Last page"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5l7.5 7.5-7.5 7.5m6-15l7.5 7.5-7.5 7.5" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue'
import type { Partner } from '../../partners/data/partners'
import type { ActivityData } from '../api/activity.api'
import { displayStatus } from '../utils'

const openMenuId = ref<number | null>(null)
const menuTop = ref(0)
const menuLeft = ref(0)

function toggleMenu(id: number, event?: MouseEvent) {
  if (openMenuId.value === id) {
    openMenuId.value = null
    return
  }
  if (event) {
    const rect = (event.currentTarget as HTMLElement).getBoundingClientRect()
    menuTop.value = rect.bottom + 4
    menuLeft.value = rect.right - 176
  }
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

onMounted(() => document.addEventListener('click', handleClickOutside))
onUnmounted(() => document.removeEventListener('click', handleClickOutside))

const props = defineProps<{
  partners: Partner[]
  activities: ActivityData[]
  pagination: { currentPage: number; lastPage: number; pageSize: number; total: number }
  perPage: number
  emptyMessage?: string
}>()

function getPartnerActivities(p: Partner): ActivityData[] {
  const seen = new Set<string>()
  return props.activities.filter(a => {
    if (a.partner_id !== p.dbId) return false
    const type = a.activity_type[0]
    if (seen.has(type)) return false
    seen.add(type)
    return true
  })
}

defineEmits<{
  (e: 'view', partner: Partner): void
  (e: 'create-activity', partner: Partner): void
  (e: 'page-change', page: number): void
  (e: 'per-page-change', count: number): void
}>()

function typeBadgeClass(type: string): string {
  switch (type) {
    case 'Workshop': case 'External Workshop': case 'Bootcamp': return 'bg-amber-50 text-amber-700'
    case 'Meeting': case 'Mentorship Session': case 'Networking Event': case 'Alumni Sharing Session': return 'bg-purple-50 text-purple-700'
    case 'Company Visit': case 'Donor Visit': return 'bg-emerald-50 text-emerald-700'
    case 'Career Talk': case 'Career Fair': case 'Mock Interview': case 'Recruitment Event': case 'Job Placement Support': return 'bg-blue-50 text-blue-700'
    case 'Technical Training': case 'Internship': return 'bg-indigo-50 text-indigo-700'
    case 'Scholarship Award': case 'Student Competition/Hackathon': case 'Graduation Event': return 'bg-orange-50 text-orange-700'
    case 'Industry Project': case 'Proposal Development': return 'bg-teal-50 text-teal-700'
    case 'CSR Activity': case 'Volunteer Activity': return 'bg-rose-50 text-rose-700'
    default: return 'bg-slate-50 text-slate-700'
  }
}

function statusClass(status: string): string {
  switch (status) {
    case 'Active': return 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
    case 'Inactive': return 'bg-slate-50 text-slate-600 ring-slate-500/20'
    case 'Expiring': return 'bg-amber-50 text-amber-700 ring-amber-600/20'
    case 'Expired': return 'bg-red-50 text-red-700 ring-red-600/20'
    default: return 'bg-slate-50 text-slate-600 ring-slate-500/20'
  }
}
</script>
