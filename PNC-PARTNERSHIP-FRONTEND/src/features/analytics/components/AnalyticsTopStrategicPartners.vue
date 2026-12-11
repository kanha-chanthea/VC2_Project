<template>
  <div class="chart-card card-enter overflow-hidden">
    <div class="flex items-center gap-2.5 mb-4">
      <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-yellow-500 flex items-center justify-center shadow-sm">
        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
      </div>
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Top Strategic Partners</h3>
        <p class="text-[11px] text-gray-400 mt-0.5">Ranked by active agreements &amp; total agreements</p>
      </div>
    </div>

    <template v-if="partners.length">
      <!-- Ranking header -->
      <div class="flex items-center text-[10px] font-semibold uppercase tracking-wider text-gray-400 mb-2 px-1">
        <span class="w-8">Rank</span>
        <span class="flex-1">Partner</span>
        <span class="w-24 text-right">Active</span>
        <span class="w-20 text-right hidden sm:block">Total</span>
      </div>

      <!-- Ranking rows -->
      <div
        v-for="(p, idx) in partners"
        :key="p.partner_name"
        class="ranking-row group flex items-center gap-2 px-2.5 py-2.5 rounded-xl transition-all duration-200 cursor-default"
        :class="idx % 2 === 0 ? 'bg-gray-50/60' : 'bg-white'"
      >
        <!-- Rank badge -->
        <div
          class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0 transition-transform duration-200 group-hover:scale-110"
          :class="rankBadge(idx)"
        >
          {{ p.rank }}
        </div>

        <!-- Partner info -->
        <div class="flex-1 min-w-0">
          <p class="text-sm font-semibold text-gray-900 truncate">{{ p.partner_name }}</p>
          <p class="text-[11px] text-gray-400 truncate">
            {{ p.industry || p.organization_type || "—" }}
          </p>
        </div>

        <!-- Active agreements bar -->
        <div class="w-24 flex items-center justify-end gap-1.5">
          <div class="hidden sm:block w-14 h-2 bg-gray-100 rounded-full overflow-hidden">
            <div
              class="h-full rounded-full transition-all duration-500 ease-out"
              :class="activeBarColor(idx)"
              :style="{ width: `${maxActive > 0 ? (p.active_agreements / maxActive) * 100 : 0}%` }"
            />
          </div>
          <span class="text-sm font-bold text-gray-800 tabular-nums">{{ p.active_agreements }}</span>
        </div>

        <!-- Total agreements -->
        <span class="w-20 text-right text-xs text-gray-500 tabular-nums hidden sm:block">{{ p.total_agreements }}</span>
      </div>
    </template>
    <div v-else class="flex flex-col items-center justify-center py-10 text-gray-400">
      <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      <span class="text-sm">No strategic partner data</span>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { TopStrategicPartner } from "../api/analytics.api";
import { computed } from "vue";

const props = defineProps<{
  partners: TopStrategicPartner[];
}>();

const maxActive = computed(() =>
  props.partners.length
    ? Math.max(...props.partners.map((p) => p.active_agreements), 1)
    : 1
);

function rankBadge(idx: number): string {
  if (idx === 0) return "bg-amber-100 text-amber-700 ring-1 ring-amber-300";
  if (idx === 1) return "bg-gray-100 text-gray-600 ring-1 ring-gray-300";
  if (idx === 2) return "bg-orange-100 text-orange-700 ring-1 ring-orange-300";
  return "bg-indigo-50 text-indigo-600 ring-1 ring-indigo-200";
}

function activeBarColor(idx: number): string {
  if (idx === 0) return "bg-amber-400";
  if (idx === 1) return "bg-gray-400";
  if (idx === 2) return "bg-orange-400";
  return "bg-indigo-400";
}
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
.ranking-row:hover {
  background-color: #f8fafc !important;
}
.card-enter {
  animation: cardSlideUp 0.5s ease-out both;
}
@keyframes cardSlideUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
