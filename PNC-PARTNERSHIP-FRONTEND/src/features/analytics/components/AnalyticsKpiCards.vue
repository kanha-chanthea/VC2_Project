<template>
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">
    <div
      v-for="(kpi, idx) in kpis"
      :key="kpi.label"
      class="kpi-card group bg-white rounded-2xl border border-gray-100/80 p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300"
      :style="{ animationDelay: `${idx * 80}ms` }"
    >
      <div class="flex items-center justify-between">
        <div>
          <p class="text-[11px] font-semibold tracking-[0.08em] text-gray-500">{{ kpi.label }}</p>
          <p class="text-2xl font-bold text-gray-900 mt-1.5 tracking-tight tabular-nums">
            {{ formatNumber(kpi.value) }}
          </p>
        </div>
        <div
          class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 shadow-sm group-hover:scale-110 transition-transform duration-300"
          :class="kpi.bgClass"
        >
          <span v-html="kpi.icon" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
export interface KpiItem {
  label: string;
  value: number | string;
  bgClass: string;
  icon: string;
}

defineProps<{
  kpis: KpiItem[];
}>();

function formatNumber(val: number | string): string {
  if (typeof val === "string") return val;
  return val.toLocaleString();
}
</script>

<style scoped>
.kpi-card {
  animation: cardSlideUp 0.5s ease-out both;
}

@keyframes cardSlideUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
