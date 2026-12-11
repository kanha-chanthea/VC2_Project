<template>
  <div class="chart-card card-enter overflow-hidden">
    <div class="flex items-center gap-2.5 mb-4">
      <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center shadow-sm">
        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
      </div>
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Agreement Status</h3>
        <p class="text-[11px] text-gray-400 mt-0.5">{{ total }} total agreements</p>
      </div>
    </div>

    <div v-if="entries.length" class="flex flex-col items-center">
      <div class="relative" style="height: 220px; width: 100%; max-width: 280px;">
        <Doughnut :data="chartData" :options="chartOptions" />
      </div>
      <!-- Legend -->
      <div class="flex flex-wrap justify-center gap-3 mt-3">
        <div v-for="(item, idx) in entries" :key="item.status" class="flex items-center gap-1.5">
          <span class="w-2.5 h-2.5 rounded-full" :style="{ backgroundColor: statusColors[item.status] || colors[idx % colors.length] }"></span>
          <span class="text-xs text-gray-600">{{ item.status }}</span>
          <span class="text-xs font-semibold text-gray-800">{{ item.count }}</span>
        </div>
      </div>
    </div>
    <div v-else class="flex flex-col items-center justify-center py-12 text-gray-400">
      <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
      <span class="text-sm">No agreement data</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { Doughnut } from "vue-chartjs";
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from "chart.js";

ChartJS.register(ArcElement, Tooltip, Legend);

const props = defineProps<{
  data: Array<{ status: string; count: number }>;
}>();

const colors = [
  "#10b981", "#6366f1", "#f59e0b", "#ef4444", "#6b7280", "#8b5cf6",
];

const statusColors: Record<string, string> = {
  Active: "#10b981",
  Draft: "#6366f1",
  Renewed: "#f59e0b",
  Expired: "#ef4444",
  Terminated: "#6b7280",
  Expiring: "#f97316",
  Inactive: "#9ca3af",
};

const entries = computed(() => props.data);

const total = computed(() =>
  entries.value.reduce((sum, e) => sum + e.count, 0)
);

const chartData = computed(() => ({
  labels: entries.value.map((e) => e.status),
  datasets: [
    {
      data: entries.value.map((e) => e.count),
      backgroundColor: entries.value.map(
        (e, i) => statusColors[e.status] || colors[i % colors.length]
      ),
      borderColor: "#ffffff",
      borderWidth: 2,
      hoverOffset: 8,
    },
  ],
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: "65%" as const,
  animation: {
    duration: 800,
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
          const total = ctx.dataset.data.reduce((a: number, b: number) => a + b, 0);
          const pct = ((ctx.parsed / total) * 100).toFixed(1);
          return ` ${ctx.label}: ${ctx.parsed} (${pct}%)`;
        },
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
.card-enter {
  animation: cardSlideUp 0.5s ease-out both;
}
@keyframes cardSlideUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
