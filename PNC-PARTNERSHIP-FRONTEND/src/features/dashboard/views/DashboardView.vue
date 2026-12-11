<template>
  <div class="dashboard animate-page-fade-in">
    <!-- ===== SKELETON ===== -->
    <template v-if="loading">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div v-for="i in 4" :key="i" class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
          <div class="flex items-center justify-between">
            <div class="space-y-3">
              <div class="h-3 w-20 bg-gray-100 rounded animate-pulse" />
              <div class="h-8 w-14 bg-gray-100 rounded animate-pulse" />
              <div class="h-3 w-16 bg-gray-50 rounded animate-pulse" />
            </div>
            <div class="w-12 h-12 rounded-xl bg-gray-50 animate-pulse" />
          </div>
        </div>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8">
          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="h-[220px] bg-gray-50 rounded-xl animate-pulse" />
          </div>
        </div>
        <div class="lg:col-span-4">
          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <div class="space-y-3">
              <div v-for="i in 4" :key="i" class="h-12 bg-gray-50 rounded-xl animate-pulse" />
            </div>
          </div>
        </div>
      </div>
    </template>
    <template v-else>
      <!-- ===== PAGE HEADER ===== -->
      <div class="page-header">
        <h1 class="page-title">Dashboard Overview</h1>
        <!-- <p class="page-subtitle">Monitor your partnership, track expiring agreements, and manage key metrics</p> -->
      </div>

      <!-- ===== KPI STATS CARDS ===== -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div v-for="(kpi, idx) in kpis" :key="idx" class="group bg-white rounded-2xl border border-gray-100/80 p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300" :style="{ animationDelay: `${idx * 0.08}s` }">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-[11px] font-semibold tracking-[0.08em] text-gray-500">{{ kpi.label }}</p>
              <p class="text-2xl font-bold text-gray-900 mt-1.5 tracking-tight tabular-nums">{{ kpi.value }}</p>
              <p class="text-xs text-gray-400 mt-1">{{ kpi.subtext }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm group-hover:scale-110 transition-transform duration-300" :class="kpi.iconBg" v-html="kpi.icon" />
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-9 space-y-6">
          <div class="bg-white rounded-2xl border border-gray-100/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
              <div>
                <h2 class="text-sm font-semibold text-gray-800">Partner status trend</h2>
              </div>
              <div class="hidden sm:flex items-center gap-3 text-xs text-gray-400">
                <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-blue-500" /> Total: <strong class="text-gray-700 font-semibold">{{ stats.totalPartners }}</strong></span>
              </div>
            </div>
            <div class="px-6 py-5 pb-6">
              <div style="height: 300px">
                <Bar v-if="barData.labels.length" :data="barData" :options="barOptions" />
                <div v-else class="h-full flex items-center justify-center text-gray-400 text-xs">No partner data</div>
              </div>
              <div v-if="barData.labels.length" class="flex items-center justify-center gap-6 mt-4 pt-4 border-t border-gray-100">
                <div v-for="item in barItems" :key="item.label" class="flex items-center gap-2">
                  <span class="w-3 h-3 rounded-sm" :style="{ backgroundColor: barColorMap[item.label] }" />
                  <span class="text-xs font-medium text-gray-600">{{ item.label }}</span>
                  <span class="text-xs font-bold text-gray-900 tabular-nums">{{ item.count }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="lg:col-span-3">
          <div class="bg-white rounded-2xl border border-gray-100/80 shadow-sm overflow-hidden lg:sticky lg:top-6">
            <div class="px-6 py-5 border-b border-gray-100">
              <div>
                <h2 class="text-sm font-semibold text-gray-800">Quick actions</h2>
                <p class="text-xs text-gray-400">Frequently used tasks</p>
              </div>
            </div>
            <div class="p-5 space-y-2.5">
              <router-link v-for="(action, i) in quickActions" :key="i" :to="action.to" class="flex items-center gap-4 w-full px-4 py-3.5 rounded-xl border border-gray-100/60 bg-gray-50/40 hover:bg-white hover:border-gray-200 hover:shadow-sm transition-all duration-200 group/action">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 shadow-sm group-hover/action:scale-110 transition-all duration-200" :class="action.iconBg">
                  <svg class="w-5 h-5" :class="action.iconColor" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5" v-html="action.iconPath" />
                </div>
                <div class="text-left flex-1 min-w-0">
                  <p class="text-sm font-semibold text-gray-800 group-hover/action:text-gray-900 transition-colors truncate">{{ action.title }}</p>
                  <p class="text-xs text-gray-400 truncate">{{ action.desc }}</p>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover/action:text-gray-400 group-hover/action:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
              </router-link>
            </div>
          </div>
        </div>

        <div class="lg:col-span-12">
          <div class="bg-white rounded-2xl border border-gray-100/80 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
              <div>
                <h2 class="text-sm font-semibold text-gray-800">Expiring Agreements</h2>
              </div>
              <router-link to="/agreements" class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-600 hover:text-amber-700 bg-amber-50 hover:bg-amber-100 px-3.5 py-2 rounded-lg transition-all duration-200">
                View All
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
              </router-link>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="bg-gradient-to-r from-blue-50 to-indigo-50/80 border-b border-blue-100">
                    <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Partner Name</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700 hidden sm:table-cell">Sector</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Expires</th>
                    <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">Status</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                  <tr v-for="({ partner, daysLeft }, i) in expiringSoonPartners" :key="partner.id" class="group/row hover:bg-amber-50/40 transition-colors duration-150" :style="{ animationDelay: `${i * 0.05}s` }">
                    <td class="px-6 py-4">
                      <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center w-9 h-9 rounded-full shrink-0 shadow-sm overflow-hidden" :style="{ background: avatarGradient(partner.name) }">
                          <img v-if="!imgError(partner.dbId) && partner.avatarUrl" :src="partner.avatarUrl" :alt="partner.name" class="w-full h-full object-cover" @error="onImgError(partner.dbId)" />
                          <span v-else class="text-white font-semibold text-xs">{{ partner.name.charAt(0).toUpperCase() }}</span>
                        </div>
                        <div class="min-w-0">
                          <div class="text-sm font-medium text-gray-900 truncate">{{ partner.name }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 hidden sm:table-cell">{{ partner.sector }}</td>
                    <td class="px-6 py-4">
                      <div class="flex items-center gap-2">
                        <span class="text-sm text-gray-900 font-medium tabular-nums">{{ formatDate(partner.end_date) }}</span>
                        <span class="text-[11px] font-medium" :class="daysLeft <= 30 ? 'text-red-500' : 'text-amber-500'">({{ daysLeft }}d)</span>
                      </div>
                    </td>
                    <td class="px-6 py-4">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 ring-1 ring-amber-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500" />
                        Expiring
                      </span>
                    </td>
                  </tr>
                  <tr v-if="expiringSoonPartners.length === 0">
                    <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-400">No partners expiring within the next 3 months</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { Bar } from 'vue-chartjs'
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  BarElement,
  Title,
  Tooltip,
  Legend,
} from 'chart.js'
import { usePartnerStore } from '../../partners/store'
import { useAgreementStore } from '../../agreements/store'
import { useAgreementNotifications } from '../../notifications/useAgreementNotifications'

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend)

const partnerStore = usePartnerStore()
const agreementStore = useAgreementStore()

const loading = ref(true)

onMounted(async () => {
  // Load partners and agreements with a high perPage to get all records for dashboard aggregates.
  // List views paginate separately via setPage().
  await Promise.all([
    partnerStore.loadPartners(1, 500),
    agreementStore.loadAgreements(true, 1, 500),
  ])

  // Scan agreements for expiring/expired notifications
  const { scanAgreements } = useAgreementNotifications()
  const result = scanAgreements()
  if (result.expired > 0 || result.expiringSoon > 0) {
    console.log(`[Notifications] ${result.expiringSoon} expiring soon, ${result.expired} expired`)
  }

  loading.value = false
})

function getTimeBoundary() {
  const now = new Date()
  const threeMonths = new Date()
  threeMonths.setMonth(threeMonths.getMonth() + 3)
  threeMonths.setHours(23, 59, 59, 999)
  return { now, threeMonths }
}

const uniquePartners = computed(() =>
  partnerStore.partners.filter(
    (p, i, arr) => arr.findIndex((x) => x.id === p.id && x.name === p.name) === i
  )
)

const stats = computed(() => {
  const { now, threeMonths } = getTimeBoundary()

  let activeCount = 0
  let inactiveCount = 0
  let expiringCount = 0
  let expiredCount = 0

  for (const p of uniquePartners.value) {
    const end = p.end_date ? new Date(p.end_date) : null
    const hasEnd = end && !isNaN(end.getTime())

    if (hasEnd && end < now) {
      expiredCount++
    } else if (hasEnd && end <= threeMonths) {
      expiringCount++
    } else if (p.status === 'Active') {
      activeCount++
    } else {
      inactiveCount++
    }
  }

  return {
    totalPartners: uniquePartners.value.length,
    activePartners: activeCount,
    inactivePartners: inactiveCount,
    expiringSoon: expiringCount,
    expiringCount,
    expiredCount,
    // Contacts and users counts are lazy — they load only on their respective pages
    totalAgreements: agreementStore.agreements.length,
    totalMou: agreementStore.agreements.filter((a) => a.type === 'Partnership Agreement (MoU)').length,
    totalActiveAgreements: agreementStore.totalActive,
    expiringAgreements: agreementStore.agreements.filter(a => {
      if (!a.endDate) return false
      if (a.type !== 'Partnership Agreement (MoU)') return false
      const end = new Date(a.endDate)
      return end >= now && end <= threeMonths
    }).length,
  }
})

const kpis = computed(() => [
  {
    label: 'Total Partners',
    value: stats.value.totalPartners,
    subtext: `${stats.value.activePartners} active`,
    iconBg: 'bg-gradient-to-br from-blue-50 to-blue-100',
    icon: '<svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>',
  },
  {
    label: 'Expiring MoU',
    value: agreementStore.totalExpiringMou,
    subtext: `of ${stats.value.totalAgreements} agreements`,
    iconBg: 'bg-gradient-to-br from-amber-50 to-orange-100',
    icon: '<svg class="w-5.5 h-5.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>',
  },
  {
    label: 'Active Agreement',
    value: agreementStore.totalActive,
    subtext: `of ${stats.value.totalAgreements} agreements`,
    iconBg: 'bg-gradient-to-br from-emerald-50 to-emerald-100',
    icon: '<svg class="w-5.5 h-5.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>',
  },
  {
    label: 'Agreements',
    value: stats.value.totalAgreements,
    subtext: `${stats.value.totalAgreements} total agreements`,
    iconBg: 'bg-gradient-to-br from-amber-50 to-amber-100',
    icon: '<svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>',
  },
])

const quickActions = [
  { to: '/contacts', title: 'Add Contact', desc: 'Create a new contact record', iconBg: 'bg-gradient-to-br from-blue-50 to-blue-100', iconColor: 'text-blue-600', iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />' },
  { to: '/partnerships', title: 'New Partnership', desc: 'Create a partnership record', iconBg: 'bg-gradient-to-br from-violet-50 to-violet-100', iconColor: 'text-violet-600', iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />' },
  { to: '/analytics', title: 'View Reports', desc: 'Analytics and insights', iconBg: 'bg-gradient-to-br from-amber-50 to-amber-100', iconColor: 'text-amber-600', iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />' },
  { to: '/users', title: 'Manage Users', desc: 'Add or manage system users', iconBg: 'bg-gradient-to-br from-rose-50 to-rose-100', iconColor: 'text-rose-600', iconPath: '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />' },
]

// Track broken partner images
const brokenImages = ref<Set<number>>(new Set());
const imgError = (dbId: number) => brokenImages.value.has(dbId);
const onImgError = (dbId: number) => { brokenImages.value.add(dbId); };

// Reset broken image tracking when partners change
watch(() => partnerStore.partners, () => {
  brokenImages.value = new Set();
});

const avatarGradients = [
  'linear-gradient(135deg, #6366f1, #8b5cf6)',
  'linear-gradient(135deg, #3b82f6, #60a5fa)',
  'linear-gradient(135deg, #10b981, #34d399)',
  'linear-gradient(135deg, #f59e0b, #fbbf24)',
  'linear-gradient(135deg, #ef4444, #f87171)',
  'linear-gradient(135deg, #ec4899, #f472b6)',
  'linear-gradient(135deg, #14b8a6, #2dd4bf)',
  'linear-gradient(135deg, #8b5cf6, #a78bfa)',
]

function avatarGradient(name: string): string {
  let hash = 0
  for (let i = 0; i < name.length; i++) hash = name.charCodeAt(i) + ((hash << 5) - hash)
  return avatarGradients[Math.abs(hash) % avatarGradients.length]
}

function formatDate(dateStr?: string): string {
  if (!dateStr) return "N/A";
  const d = new Date(dateStr + (dateStr.includes('T') ? '' : 'T00:00:00'));
  return d.toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" });
}

function statusBadgeClass(status: string): string {
  const map: Record<string, string> = {
    Active: 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/60',
    Inactive: 'bg-slate-50 text-slate-600 ring-1 ring-slate-200/60',
    Expiring: 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/60',
    Expired: 'bg-red-50 text-red-700 ring-1 ring-red-200/60',
    'Expiring Soon': 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/60',
  }
  return map[status] || 'bg-gray-50 text-gray-600 ring-1 ring-gray-200/60'
}

function statusDotClass(status: string): string {
  const map: Record<string, string> = {
    Active: 'bg-emerald-500',
    Inactive: 'bg-slate-400',
    Expiring: 'bg-blue-500',
    Expired: 'bg-red-500',
    'Expiring Soon': 'bg-amber-500',
  }
  return map[status] || 'bg-gray-400'
}

const barColorMap: Record<string, string> = {
  'Active Partners': '#10b981',
  'Expiring Soon': '#f59e0b',
  'Inactive Partners': '#94a3b8',
  'Expired': '#ef4444',
}

const kpiLabels = ['Active Partners', 'Expiring Soon', 'Inactive Partners', 'Expired']

const barItems = computed(() =>
  kpiLabels.map((label) => ({
    label,
    count: label === 'Active Partners' ? stats.value.activePartners
         : label === 'Expiring Soon' ? stats.value.expiringSoon
         : label === 'Inactive Partners' ? stats.value.inactivePartners
         : stats.value.expiredCount,
  }))
)

const visibleStatuses = computed(() =>
  barItems.value.filter((i) => i.count > 0).map((i) => i.label)
)

const barData = computed(() => ({
  labels: visibleStatuses.value,
  datasets: [{
    label: 'Count',
    data: visibleStatuses.value.map((s) => barItems.value.find((i) => i.label === s)!.count),
    backgroundColor: visibleStatuses.value.map((s) => barColorMap[s]),
    borderRadius: 8,
    borderSkipped: false,
    barThickness: 56,
    hoverBackgroundColor: visibleStatuses.value.map((s) => barColorMap[s]),
  }],
}))

const barOptions = {
  responsive: true,
  maintainAspectRatio: false,
  animation: {
    duration: 800,
    easing: 'easeOutQuart' as const,
  },
  plugins: {
    legend: { display: false },
    tooltip: {
      backgroundColor: '#fff',
      titleColor: '#1e293b',
      bodyColor: '#1e293b',
      borderColor: '#e2e8f0',
      borderWidth: 1,
      padding: 14,
      cornerRadius: 12,
      displayColors: true,
      boxPadding: 4,
      callbacks: {
        label: (ctx: { parsed: { y: number | null } }) => {
          const val = ctx.parsed.y ?? 0
          return ` ${val} partner${val !== 1 ? 's' : ''}`
        },
      },
    },
  },
  scales: {
    y: {
      beginAtZero: true,
      ticks: {
        precision: 0,
        font: { size: 11 },
        stepSize: 1,
      },
      grid: { color: 'rgba(0,0,0,0.04)', drawBorder: false },
    },
    x: {
      grid: { display: false },
      ticks: {
        font: { size: 12, weight: 'bold' as const },
        color: '#475569',
      },
    },
  },
}

const expiringSoonPartners = computed(() => {
  const { now, threeMonths } = getTimeBoundary()

  return uniquePartners.value
    .filter(p => {
      if (!p.end_date) return false
      const end = new Date(p.end_date)
      return end >= now && end <= threeMonths
    })
    .map(p => ({
      partner: p,
      daysLeft: Math.ceil((new Date(p.end_date!).getTime() - now.getTime()) / (1000 * 60 * 60 * 24))
    }))
    .sort((a, b) => a.daysLeft - b.daysLeft)
})
</script>

<style scoped>
.dashboard { --card-duration: 0.5s; }
tbody tr { animation: rowFade 0.4s ease-out both; }
@keyframes rowFade {
  from { opacity: 0; }
  to { opacity: 1; }
}

.page-header { margin-bottom: 32px; }
.page-title { font-size: 28px; font-weight: 700; color: #1f2937; margin: 0; }
.page-subtitle { font-size: 14px; color: #6b7280; margin-top: 6px; }
</style>