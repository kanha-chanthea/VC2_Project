<template>
  <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <div class="flex items-center gap-2.5">
        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 shadow-sm">
          <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
          </svg>
        </div>
        <div>
          <h2 class="text-sm font-semibold text-slate-800">Top Partners by Activity</h2>
          <p class="text-xs text-slate-400">Top 3 partners with the most activities</p>
        </div>
      </div>
    </div>
    <div class="p-5">
      <div v-if="topPartners.length > 0" class="flex flex-col lg:flex-row gap-6">
        <!-- Left: Ranked List -->
        <div class="w-full lg:w-1/2 min-w-0">
          <div class="space-y-3">
            <div
              v-for="(item, i) in topPartners"
              :key="item.partnerId"
              class="flex items-center gap-3 py-2.5 px-3 rounded-lg hover:bg-slate-50 transition-colors"
            >
              <span class="w-7 h-7 rounded-full flex items-center justify-center text-sm font-bold shrink-0"
                :class="i === 0 ? 'bg-amber-100 text-amber-700' : i === 1 ? 'bg-slate-100 text-slate-600' : 'bg-orange-100 text-orange-700'"
              >{{ i + 1 }}</span>
              <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-slate-800 truncate">{{ item.partnerName }}</p>
                <div class="flex items-center gap-2 mt-1">
                  <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div
                      class="h-full rounded-full transition-all duration-500"
                      :style="{ width: (item.count / maxCount * 100) + '%', background: barColors[i] }"
                    ></div>
                  </div>
                  <span class="text-xs font-semibold text-slate-500 w-6 text-right tabular-nums">{{ item.count }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Right: KPI Cards -->
        <div class="flex-1 w-full min-w-0">
          <div class="grid grid-cols-2 gap-3">
            <div
              v-for="(kpi, idx) in kpis"
              :key="idx"
              class="group bg-gradient-to-br from-slate-50 to-white rounded-xl border border-slate-200/60 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300"
            >
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0 flex-1">
                  <p class="text-xs font-semibold tracking-[0.08em] text-slate-500">{{ kpi.label }}</p>
                  <div v-if="kpi.badge !== undefined" class="flex items-center gap-2 mt-1">
                    <p class="text-lg font-bold tracking-tight truncate" :class="kpi.color || 'text-slate-900'">{{ kpi.value }}</p>
                    <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0" :class="kpi.badgeClass">{{ kpi.badge }}</span>
                  </div>
                  <p v-else class="text-lg font-bold text-slate-900 mt-1 tracking-tight tabular-nums truncate leading-tight">{{ kpi.value }}</p>
                  <p v-if="'subtext' in kpi" class="text-[11px] text-slate-400 mt-0.5 truncate">{{ (kpi as any).subtext }}</p>
                </div>
                <div
                  class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 shadow-sm group-hover:scale-110 transition-transform duration-300"
                  :class="kpi.iconBg"
                  v-html="kpi.icon"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div v-else class="text-center py-8 text-sm text-slate-400">No activity data available</div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import type { ActivityData } from '../api/activity.api'
import type { Partner } from '../../partners/data/partners'

const props = defineProps<{
  activities: ActivityData[]
  partners: Partner[]
}>()

const barColors = ['#f59e0b', '#3b82f6', '#10b981']

/** Set of valid (non-deleted) partner IDs */
const validPartnerIds = computed(() => new Set(props.partners.map(p => p.dbId)))

/** Filter activities to only include those belonging to valid partners */
const validActivities = computed(() =>
  props.activities.filter(a => validPartnerIds.value.has(a.partner_id))
)

/**
 * Resolve the partner name from the partners store, falling back
 * to the activity's embedded partner data (handles both `name`
 * from the API and `partner_name` from seed data).
 */
function resolvePartnerName(pid: number, activity: ActivityData): string {
  const fromStore = props.partners.find(p => p.dbId === pid)
  if (fromStore?.name) return fromStore.name
  if (activity.partner) {
    return activity.partner.partner_name ?? activity.partner.name ?? `Partner #${pid}`
  }
  return `Partner #${pid}`
}

const partnerActivityMap = computed(() => {
  const map = new Map<number, { name: string; count: number }>()

  for (const a of validActivities.value) {
    const pid = a.partner_id
    if (!map.has(pid)) {
      map.set(pid, { name: resolvePartnerName(pid, a), count: 0 })
    }
    map.get(pid)!.count++
  }
  return map
})

const topPartners = computed(() => {
  return Array.from(partnerActivityMap.value.entries())
    .map(([partnerId, data]) => ({ partnerId, partnerName: data.name, count: data.count }))
    .sort((a, b) => b.count - a.count)
    .slice(0, 3)
})

const maxCount = computed(() => topPartners.value.length > 0 ? topPartners.value[0].count : 1)

const partnersEngaged = computed(() => {
  const unique = new Set<number>()
  for (const a of validActivities.value) {
    unique.add(a.partner_id)
  }
  return unique.size
})

const topActivityEntry = computed(() => {
  const map = new Map<string, number>()
  for (const a of validActivities.value) {
    for (const t of a.activity_type) {
      map.set(t, (map.get(t) || 0) + 1)
    }
  }
  if (map.size === 0) return null
  const sorted = [...map.entries()].sort((a, b) => b[1] - a[1])
  return { name: sorted[0][0], count: sorted[0][1] }
})

const activePartners = computed(() => {
  return props.partners.filter(p => p.status === 'Active').length
})

const kpis = computed(() => [
  {
    label: 'Total activities',
    value: validActivities.value.length,
    iconBg: 'bg-gradient-to-br from-blue-50 to-blue-100',
    icon: '<svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>',
  },
  {
    label: 'Most frequent activity',
    value: topActivityEntry.value?.name ?? 'N/A',
    badge: topActivityEntry.value?.count ?? undefined,
    badgeClass: 'bg-amber-100 text-amber-700',
    color: 'text-amber-700',
    iconBg: 'bg-gradient-to-br from-amber-50 to-orange-100',
    icon: '<svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>',
  },
  {
    label: 'Partners collaborating',
    value: `${partnersEngaged.value}`,
    iconBg: 'bg-gradient-to-br from-purple-50 to-purple-100',
    icon: '<svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 0 2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128m0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42" /></svg>',
  },
  {
    label: 'Active partners',
    value: activePartners.value,
    iconBg: 'bg-gradient-to-br from-emerald-50 to-emerald-100',
    icon: '<svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>',
  },
])
</script>
