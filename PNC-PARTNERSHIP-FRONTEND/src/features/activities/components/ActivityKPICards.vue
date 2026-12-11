<template>
  <div class="grid grid-cols-2 gap-4">
    <div
      v-for="(kpi, idx) in kpis"
      :key="idx"
      class="group bg-white rounded-2xl border border-slate-200/70 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300"
    >
      <div class="flex items-start justify-between">
        <div class="min-w-0 flex-1">
          <p class="text-[10px] font-semibold tracking-[0.08em] text-slate-500 uppercase">{{ kpi.label }}</p>
          <p class="text-xl font-bold text-slate-900 mt-1.5 tracking-tight tabular-nums truncate">{{ kpi.value }}</p>
          <p class="text-xs text-slate-400 mt-1 truncate">{{ kpi.subtext }}</p>
        </div>
        <div
          class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 ml-3 shadow-sm group-hover:scale-110 transition-transform duration-300"
          :class="kpi.iconBg"
          v-html="kpi.icon"
        />
      </div>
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

const currentMonth = new Date().getMonth()
const currentYear = new Date().getFullYear()

/** Set of valid (non-deleted) partner IDs */
const validPartnerIds = computed(() => new Set(props.partners.map(p => p.dbId)))

/** Filter activities to only include those belonging to valid partners */
const validActivities = computed(() =>
  props.activities.filter(a => validPartnerIds.value.has(a.partner_id))
)

const activitiesThisMonth = computed(() => {
  return validActivities.value.filter(a => {
    if (!a.activity_date) return false
    const d = new Date(a.activity_date)
    return d.getMonth() === currentMonth && d.getFullYear() === currentYear
  }).length
})

const uniqueActivityTypes = computed(() => {
  const types = new Set<string>()
  for (const a of validActivities.value) {
    for (const t of a.activity_type) {
      types.add(t)
    }
  }
  return types.size
})

const topPartnerEntry = computed(() => {
  const map = new Map<string, number>()
  for (const a of validActivities.value) {
    const name = a.partner?.partner_name || `Partner #${a.partner_id}`
    map.set(name, (map.get(name) || 0) + 1)
  }
  if (map.size === 0) return null
  const sorted = [...map.entries()].sort((a, b) => b[1] - a[1])
  return { name: sorted[0][0], count: sorted[0][1] }
})

const partnersEngaged = computed(() => {
  const unique = new Set<number>()
  for (const a of validActivities.value) {
    unique.add(a.partner_id)
  }
  return unique.size
})

const activePartnersCount = computed(() =>
  props.partners.filter(p => p.status === 'Active').length
)

const kpis = computed(() => [
  {
    label: 'Total Activities',
    value: validActivities.value.length,
    subtext: `${uniqueActivityTypes.value} activity types`,
    iconBg: 'bg-gradient-to-br from-blue-50 to-blue-100',
    icon: '<svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" /></svg>',
  },
  {
    label: 'Most Active Partner',
    value: topPartnerEntry.value?.name ?? 'N/A',
    subtext: topPartnerEntry.value ? `${topPartnerEntry.value.count} activities` : 'No data',
    iconBg: 'bg-gradient-to-br from-amber-50 to-orange-100',
    icon: '<svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>',
  },
  {
    label: 'Activities This Month',
    value: activitiesThisMonth.value,
    subtext: `of ${validActivities.value.length} total activities`,
    iconBg: 'bg-gradient-to-br from-emerald-50 to-emerald-100',
    icon: '<svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>',
  },
  {
    label: 'Activity Type Diversity',
    value: `${uniqueActivityTypes.value}`,
    subtext: `${uniqueActivityTypes.value} distinct types used`,
    iconBg: 'bg-gradient-to-br from-purple-50 to-purple-100',
    icon: '<svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 0 2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128m0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42" /></svg>',
  },
  {
    label: 'Partners Collaborating',
    value: partnersEngaged.value,
    subtext: `of ${props.partners.length} total partners`,
    iconBg: 'bg-gradient-to-br from-purple-50 to-purple-100',
    icon: '<svg class="w-5 h-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 0 2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128m0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42" /></svg>',
  },
  {
    label: 'Active Partners',
    value: activePartnersCount.value,
    subtext: `${partnersEngaged.value} collaborating in activities`,
    iconBg: 'bg-gradient-to-br from-emerald-50 to-emerald-100',
    icon: '<svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>',
  },
])
</script>
