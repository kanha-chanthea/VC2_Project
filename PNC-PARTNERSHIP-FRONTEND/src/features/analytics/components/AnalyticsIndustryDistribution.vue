<template>
  <div class="chart-card card-enter overflow-hidden">
    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-sm">
          <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-gray-900">Industry Distribution</h3>
        </div>
      </div>
    </div>

    <div v-if="entries.length" class="flex flex-col">
      <!-- Chart area -->
      <div class="relative" :style="{ height: `${Math.min(400, Math.max(240, entries.length * 36))}px` }">
        <Bar
          ref="barChartRef"
          :data="chartData"
          :options="chartOptions"
        />
        <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-transparent via-transparent to-white/5 rounded-lg" />
      </div>

      <!-- Industry names directly under each bar -->
      <div class="flex" style="margin-left: 48px; margin-right: 16px;">
        <div
          v-for="[industry] in entries"
          :key="industry"
          class="text-center overflow-hidden whitespace-nowrap"
          :style="{ width: `${100 / entries.length}%` }"
        >
          <span class="text-[10px] font-semibold text-slate-700" :title="industry">
            {{ industry.length > 6 ? industry.slice(0, 5) + '...' : industry }}
          </span>
        </div>
      </div>
    </div>

    <div v-else class="flex flex-col items-center justify-center py-12 text-gray-400">
      <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
      </svg>
      <span class="text-sm">No industry data available</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from "vue";
import { Bar } from "vue-chartjs";
import {
  Chart as ChartJS,
  BarElement,
  CategoryScale,
  LinearScale,
  Tooltip,
} from "chart.js";

ChartJS.register(BarElement, CategoryScale, LinearScale, Tooltip);

const props = defineProps<{
  industryCounts: Record<string, number>;
}>();

const barChartRef = ref<InstanceType<typeof Bar> | null>(null);
defineExpose({ barChartRef });

const colors = [
  "#6366f1", "#06b6d4", "#f59e0b", "#ef4444", "#10b981",
  "#ec4899", "#8b5cf6", "#f97316", "#14b8a6", "#84cc16",
  "#3b82f6", "#e11d48", "#0ea5e9", "#a855f7", "#22c55e",
];

function getColor(industry: string): string {
  let hash = 0;
  for (let i = 0; i < industry.length; i++) hash = industry.charCodeAt(i) + ((hash << 5) - hash);
  return colors[Math.abs(hash) % colors.length];
}

const entries = computed(() => Object.entries(props.industryCounts));

const maxCount = computed(() =>
  entries.value.length ? Math.max(...entries.value.map(([, c]) => c)) : 0
);

const chartData = computed(() => ({
  labels: entries.value.map(([l]) => l),
  datasets: [{
    label: "Partners",
    data: entries.value.map(([, c]) => c),
    backgroundColor: entries.value.map(([industry]) => {
      const color = getColor(industry);
      return color + "CC";
    }),
    borderColor: entries.value.map(([industry]) => getColor(industry)),
    borderWidth: 1,
    borderRadius: 4,
    borderSkipped: false,
    barPercentage: 0.55,
    categoryPercentage: 0.75,
    hoverBackgroundColor: entries.value.map(([industry]) => getColor(industry)),
  }],
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,

  animation: {
    duration: 1000,
    easing: "easeOutQuart" as const,
  },
  plugins: {
    legend: { display: false },
    tooltip: {
      enabled: true,
      backgroundColor: "#1e293b",
      titleFont: { size: 12, weight: "bold" as const },
      bodyFont: { size: 11 },
      padding: { x: 14, y: 10 },
      cornerRadius: 8,
      displayColors: true,
      boxPadding: 6,
      borderColor: "rgba(255,255,255,0.08)",
      borderWidth: 1,
      callbacks: {
        label: (ctx: any) => {
          const total = (ctx.dataset.data as number[]).reduce((a: number, b: number) => a + b, 0);
          const pct = ((ctx.parsed.y / total) * 100).toFixed(1);
          return ` ${ctx.label}: ${ctx.parsed.y} partner${ctx.parsed.y !== 1 ? "s" : ""} (${pct}%)`;
        },
      },
    },
  },
  scales: {
    y: {
      beginAtZero: true,
      suggestedMax: Math.max(5, maxCount.value + 2),
      grid: {
        color: "rgba(0,0,0,0.04)",
        drawBorder: false,
      },
      ticks: {
        font: { size: 10, weight: 500 },
        color: "#94a3b8",
        precision: 0,
        stepSize: 1,
      },
      title: {
        display: true,
        text: "Partners",
        font: { size: 10, weight: 600 },
        color: "#94a3b8",
      },
    },
    x: {
      grid: { display: false },
      ticks: {
        font: { size: 10, weight: 600 },
        color: "#334155",
        display: false,
      },
    },
  },
};
</script>

<style scoped>
.chart-card {
  background: white;
  border-radius: 14px;
  padding: 1.25rem;
  box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.04), 0 1px 2px -1px rgb(0 0 0 / 0.06);
  border: 1px solid rgb(241 245 249 / 0.9);
  transition: box-shadow 0.3s ease, transform 0.3s ease;
}
.chart-card:hover {
  box-shadow: 0 4px 12px 0 rgb(0 0 0 / 0.06), 0 2px 4px -2px rgb(0 0 0 / 0.08);
  transform: translateY(-1px);
}

.chart-card :deep(canvas) {
  max-height: 500px !important;
}

.card-enter {
  animation: cardSlideUp 0.5s ease-out both;
}
@keyframes cardSlideUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
