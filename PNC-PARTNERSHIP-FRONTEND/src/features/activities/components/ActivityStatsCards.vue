<template>
  <div class="space-y-6">
    <!-- Activity Type Distribution Chart (Doughnut) -->
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
          <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-500 shadow-sm">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 3H19.5V9" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-9-9" />
            </svg>
          </div>
          <div>
            <h2 class="text-sm font-semibold text-slate-800">Activity Type Distribution</h2>
            <p class="text-xs text-slate-400">{{ validActivities.length }} total activities</p>
          </div>
        </div>
      </div>
      <div class="p-5">
        <div v-if="typeDistribution.length > 0" class="flex flex-col md:flex-row items-center gap-6">
          <!-- Chart -->
          <div class="w-full md:w-1/2 max-w-[280px] shrink-0">
            <div class="relative" style="height: 220px;">
              <Doughnut
                v-if="doughnutData.labels.length"
                :data="doughnutData"
                :options="doughnutOptions"
              />
              <div v-else class="h-full flex items-center justify-center text-xs text-slate-400">No data</div>
            </div>
          </div>
          <!-- Legend -->
          <div class="flex-1 w-full min-w-0">
            <div class="space-y-2.5 max-h-[260px] overflow-y-auto pr-2 custom-scrollbar">
              <div
                v-for="item in typeDistribution"
                :key="item.type"
                class="flex items-center gap-3 py-1.5 px-2 rounded-lg hover:bg-slate-50 transition-colors group/legend"
              >
                <span
                  class="w-3 h-3 rounded-full shrink-0 ring-2 ring-white shadow-sm"
                  :style="{ backgroundColor: item.color }"
                />
                <span class="text-sm text-slate-700 flex-1 min-w-0 truncate group-hover/legend:text-slate-900 transition-colors">{{ item.type }}</span>
                <div class="flex items-center gap-2 shrink-0">
                  <span class="text-sm font-semibold text-slate-800 tabular-nums">{{ item.count }}</span>
                  <span class="text-xs text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded-md font-medium">{{ item.percent }}%</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-else class="py-8 text-center">
          <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 3H19.5V9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-9-9" />
          </svg>
          <p class="text-sm text-slate-400">No activities to display.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  ArcElement,
  Tooltip,
  Legend,
} from 'chart.js'
import type { ActivityData } from '../api/activity.api'
import type { Partner } from '../../partners/data/partners'

ChartJS.register(ArcElement, Tooltip, Legend)

const props = defineProps<{
  activities: ActivityData[]
  partners: Partner[]
}>()

// ─── Doughnut Chart Colors ──────────────────────────────
const chartColors = [
  '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
  '#ec4899', '#14b8a6', '#f97316', '#6366f1', '#84cc16',
  '#06b6d4', '#d946ef', '#0ea5e9', '#22c55e', '#eab308',
  '#a855f7', '#64748b', '#fb923c', '#2dd4bf', '#f472b6',
  '#38bdf8', '#4ade80', '#facc15', '#c084fc', '#94a3b8',
]

/** Set of valid (non-deleted) partner IDs */
const validPartnerIds = computed(() => new Set(props.partners.map(p => p.dbId)))

/** Filter activities to only include those belonging to valid partners */
const validActivities = computed(() =>
  props.activities.filter(a => validPartnerIds.value.has(a.partner_id))
)

// ─── Type Distribution (for doughnut) ───────────────────
const typeDistribution = computed(() => {
  const typeCounts = new Map<string, number>()
  for (const a of validActivities.value) {
    for (const t of a.activity_type) {
      typeCounts.set(t, (typeCounts.get(t) || 0) + 1)
    }
  }
  const total = validActivities.value.length || 1
  const sorted = [...typeCounts.entries()]
    .sort((a, b) => b[1] - a[1])
    .map(([type, count], idx) => ({
      type,
      count,
      percent: Math.round((count / total) * 100),
      color: chartColors[idx % chartColors.length],
    }))
  return sorted
})

const doughnutData = computed(() => ({
  labels: typeDistribution.value.map((i) => i.type),
  datasets: [{
    data: typeDistribution.value.map((i) => i.count),
    backgroundColor: typeDistribution.value.map((i) => i.color),
    borderWidth: 2,
    borderColor: '#fff',
    hoverBorderColor: '#fff',
    hoverBorderWidth: 3,
    hoverOffset: 8,
  }],
}))

const doughnutOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: '60%',
  animation: {
    animateRotate: true,
    duration: 800,
    easing: 'easeOutQuart' as const,
  },
  plugins: {
    legend: { display: false },
    tooltip: {
      backgroundColor: '#fff',
      titleColor: '#1e293b',
      bodyColor: '#475569',
      borderColor: '#e2e8f0',
      borderWidth: 1,
      padding: 12,
      cornerRadius: 10,
      boxPadding: 6,
      usePointStyle: true,
      callbacks: {
        label: (ctx: any) => {
          const val = ctx.parsed || 0
          const total = (ctx.dataset?.data as number[])?.reduce((a: number, b: number) => a + b, 0) || 1
          const pct = Math.round((val / total) * 100)
          return ` ${ctx.label}: ${val} (${pct}%)`
        },
      },
    },
  },
}


</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}
</style>
