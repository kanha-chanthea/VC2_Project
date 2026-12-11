<template>
  <div class="bg-white rounded-2xl border border-slate-200/70 overflow-hidden shadow-sm">
    <!-- Header with gradient -->
    <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-blue-50/40">
      <div class="flex items-center gap-2.5">
        <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-500 shadow-sm">
          <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
          </svg>
        </div>
        <div>
          <h2 class="text-sm font-semibold text-slate-800">Sector Breakdown</h2>
          <!-- <p class="text-xs text-slate-500">Portfolio distribution</p> -->
        </div>
      </div>
    </div>

    <div class="p-5">
      <div class="flex items-center gap-4 mb-5 pb-4 border-b border-slate-100">
        <div class="flex flex-col items-start">
          <span class="text-[11px] font-semibold text-slate-400  tracking-wider">Total Partners</span>
          <span class="text-xl font-extrabold text-slate-900 tracking-tight">
            {{ totalPartners.toLocaleString() }}
          </span>
        </div>
        <div class="w-px h-8 bg-slate-200" aria-hidden="true" />
        <div class="flex flex-col items-start">
          <span class="text-[11px] font-semibold text-slate-400 tracking-wider">Active</span>
          <span class="text-xl font-extrabold text-emerald-600 tracking-tight">
            {{ activeCount.toLocaleString() }}
          </span>
        </div>
      </div>

      <div v-if="sortedSectors.length" class="space-y-4">
        <div v-for="(item, idx) in sortedSectors" :key="item.sector" class="space-y-1.5">
          <div class="flex justify-between items-center text-sm">
            <div class="flex items-center gap-2 min-w-0">
              <span
                class="w-2 h-2 rounded-full shrink-0"
                :style="{ backgroundColor: item.color }"
                aria-hidden="true"
              />
              <span class="text-slate-700 font-medium truncate">{{ item.sector }}</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <span class="text-slate-400 text-xs">{{ item.percent }}%</span>
              <span class="text-slate-500 font-medium text-xs bg-slate-100 px-1.5 py-0.5 rounded-md">{{ item.count }}</span>
            </div>
          </div>
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div
              class="h-full rounded-full transition-all duration-700 ease-out"
              :style="{
                width: `${item.percent}%`,
                backgroundColor: item.color,
              }"
            />
          </div>
        </div>
      </div>

      <div v-else class="py-8 text-center">
        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
        </svg>
        <p class="text-sm text-slate-400">No data to display.</p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { Partner } from '../data/partners';

const props = defineProps<{
  partners: Partner[];
  totalPartners?: number;
  activeCount?: number;
}>();

const palette = [
  '#2563eb', // blue
  '#16a34a', // green
  '#f59e0b', // amber
  '#dc2626', // red
  '#7c3aed', // violet
  '#0ea5e9', // sky
];

const totalPartners = computed(() => props.totalPartners ?? props.partners.length);
const activeCount = computed(() => props.activeCount ?? props.partners.filter(p => p.status === 'Active').length);

const distribution = computed(() => {
  const map = new Map<string, number>();
  for (const p of props.partners) {
    map.set(p.sector, (map.get(p.sector) ?? 0) + 1);
  }
  return Array.from(map.entries()).map(([sector, count]) => ({ sector, count }));
});

const sortedSectors = computed(() => {
  const total = props.partners.length;
  const items = [...distribution.value].sort((a, b) => b.count - a.count);
  return items.map((it, idx) => ({
    ...it,
    percent: total === 0 ? 0 : Math.round((it.count / total) * 1000) / 10,
    color: palette[idx % palette.length],
  }));
});
</script>
