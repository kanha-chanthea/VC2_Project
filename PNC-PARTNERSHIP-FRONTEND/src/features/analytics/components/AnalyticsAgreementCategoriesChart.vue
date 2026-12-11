<template>
  <div class="chart-card card-enter overflow-hidden">
    <div class="flex items-center gap-2.5 mb-4">
      <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center shadow-sm">
        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
        </svg>
      </div>
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Agreement Categories</h3>
        <p class="text-[11px] text-gray-400 mt-0.5">{{ entries.length }} categories</p>
      </div>
    </div>

    <div v-if="entries.length" class="relative" :style="{ height: `${Math.min(500, Math.max(300, entries.length * 56))}px` }">
      <Bar :data="chartData" :options="chartOptions" />
    </div>
    <div v-else class="flex flex-col items-center justify-center py-12 text-gray-400">
      <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
      </svg>
      <span class="text-sm">No category data</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { Bar } from "vue-chartjs";
import {
  Chart as ChartJS,
  BarElement,
  CategoryScale,
  LinearScale,
  Tooltip,
  Legend,
} from "chart.js";

ChartJS.register(BarElement, CategoryScale, LinearScale, Tooltip, Legend);

const props = defineProps<{
  data: Array<{ category: string; count: number; color: string }>;
}>();

const entries = computed(() => props.data);

const maxCount = computed(() =>
  entries.value.length ? Math.max(...entries.value.map((e) => e.count)) : 0
);

const chartData = computed(() => ({
  labels: entries.value.map((e) => e.category),
  datasets: [
    {
      label: "Agreements",
      data: entries.value.map((e) => e.count),
      backgroundColor: entries.value.map((e) => e.color + "CC"),
      borderColor: entries.value.map((e) => e.color),
      borderWidth: 1,
      borderRadius: 4,
      borderSkipped: false,
      barPercentage: 0.6,
      categoryPercentage: 0.75,
      hoverBackgroundColor: entries.value.map((e) => e.color),
    },
  ],
}));

const chartOptions = {
  indexAxis: "y" as const,
  responsive: true,
  maintainAspectRatio: false,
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
        label: (ctx: any) => ` ${ctx.parsed.x} agreement${ctx.parsed.x !== 1 ? "s" : ""}`,
      },
    },
  },
  scales: {
    x: {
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
        text: "Agreements",
        font: { size: 10, weight: 600 },
        color: "#94a3b8",
      },
    },
    y: {
      grid: { display: false },
      ticks: {
        font: { size: 11, weight: 600 },
        color: "#334155",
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
