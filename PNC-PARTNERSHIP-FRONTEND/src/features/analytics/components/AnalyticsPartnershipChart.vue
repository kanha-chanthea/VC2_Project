<template>
  <div class="chart-card card-enter overflow-hidden">
    <div class="flex items-center justify-between mb-4">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center shadow-sm">
          <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
          </svg>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-gray-900">Partnership Growth</h3>
          <p class="text-[11px] text-gray-400 mt-0.5">
            {{ totalDisplay }} total <span class="lowercase">{{ props.period === "Month" ? "Monthly" : props.period === "Quarter" ? "Quarterly" : "Yearly" }}</span> growth
          </p>
        </div>
      </div>
      <div class="flex gap-1 p-0.5 bg-gray-100/80 rounded-lg">
        <button
          v-for="p in periods"
          :key="p"
          @click="$emit('update:period', p)"
          :class="[
            period === p
              ? 'bg-white text-gray-900 shadow-sm shadow-gray-200/50 ring-1 ring-gray-200/80'
              : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50/80'
          ]"
          class="px-2.5 py-1 text-xs font-semibold rounded-md transition-all duration-200"
        >
          {{ p }}
        </button>
      </div>
    </div>

    <div class="chart-wrapper" :style="{ height: '200px' }">
      <div class="chart-bg" />

      <!-- Loading state -->
      <div v-if="loading" class="absolute inset-0 flex items-center justify-center">
        <div class="flex flex-col items-center gap-2">
          <svg class="w-6 h-6 text-blue-400 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          <span class="text-sm text-gray-400">Loading...</span>
        </div>
      </div>

      <!-- Chart -->
      <Line
        v-else-if="chartData.labels.length"
        :key="chartKey"
        :data="chartData"
        :options="chartOptions"
      />
      <!-- Empty state -->
      <div v-else class="absolute inset-0 flex flex-col items-center justify-center text-gray-400 gap-2">
        <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
        </svg>
        <span class="text-sm">No partnership data yet</span>
      </div>
      <!-- Decorative bottom gradient bar -->
      <div class="absolute bottom-0 left-0 right-0 h-6 bg-gradient-to-t from-blue-50/60 via-blue-50/20 to-transparent pointer-events-none" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch } from "vue";
import { Line } from "vue-chartjs";
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  Title,
  Tooltip,
  Legend,
  Filler,
} from "chart.js";

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend, Filler);

const props = defineProps<{
  growthLabels: string[];
  growthData: number[];
  period: string;
  loading?: boolean;
}>();

const emit = defineEmits<{
  "update:period": [value: string];
}>();

const periods = ["Month", "Quarter", "Year"];
const chartKey = ref(0);
const lineChartRef = ref<InstanceType<typeof Line> | null>(null);
defineExpose({ lineChartRef });

const totalDisplay = computed(() => {
  const data = props.growthData;
  return data.length > 0 ? data[data.length - 1] : 0;
});

const chartData = computed(() => ({
  labels: props.growthLabels,
  datasets: [
    {
      label: "Partnerships",
      data: props.growthData,
      borderColor: "#3b82f6",
      backgroundColor: (ctx: any) => {
        if (!ctx.chart?.chartArea) return "rgba(59, 130, 246, 0.08)";
        const chartArea = ctx.chart.chartArea;
        const gradient = ctx.chart.ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
        gradient.addColorStop(0, "rgba(59, 130, 246, 0.35)");
        gradient.addColorStop(0.3, "rgba(59, 130, 246, 0.18)");
        gradient.addColorStop(0.6, "rgba(59, 130, 246, 0.08)");
        gradient.addColorStop(1, "rgba(59, 130, 246, 0.03)");
        return gradient;
      },
      fill: true,
      tension: 0.35,
      pointBackgroundColor: "#ffffff",
      pointBorderColor: "#3b82f6",
      pointBorderWidth: 2,
      pointRadius: 4,
      pointHoverRadius: 7,
      pointHoverBackgroundColor: "#3b82f6",
      pointHoverBorderColor: "#ffffff",
      pointHoverBorderWidth: 3,
      borderWidth: 2.5,
    },
  ],
}));

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  animation: {
    duration: 1200,
    easing: "easeInOutQuart" as const,
  },
  transitions: {
    active: {
      animation: {
        duration: 300,
      },
    },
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
          return ` ${ctx.dataset.label}: ${ctx.parsed.y}`;
        },
      },
    },
  },
  scales: {
    y: {
      beginAtZero: true,
      grid: {
        color: "rgba(0,0,0,0.04)",
        drawBorder: false,
      },
      ticks: {
        precision: 0,
        font: { size: 10, weight: 500 },
        color: "#94a3b8",
      },
    },
    x: {
      grid: { display: false },
      ticks: {
        font: { size: 10, weight: 500 },
        color: "#64748b",
      },
    },
  },
  interaction: {
    intersect: false,
    mode: "index" as const,
  },
};

watch(() => props.period, () => {
  chartKey.value++;
});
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

.chart-wrapper {
  position: relative;
  width: 100%;
  z-index: 0;
}
.chart-wrapper :deep(canvas) {
  max-height: 200px !important;
}

.chart-bg {
  position: absolute;
  inset: 0;
  background: 
    radial-gradient(ellipse 60% 40% at 50% 85%, rgba(59, 130, 246, 0.03) 0%, transparent 70%),
    radial-gradient(ellipse 80% 30% at 50% 90%, rgba(59, 130, 246, 0.02) 0%, transparent 60%);
  pointer-events: none;
  z-index: 0;
}

.card-enter {
  animation: cardSlideUp 0.5s ease-out both;
}
@keyframes cardSlideUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
