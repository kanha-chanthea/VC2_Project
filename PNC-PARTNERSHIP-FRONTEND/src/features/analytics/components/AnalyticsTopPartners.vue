<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-enter">
    <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
      <div>
        <h3 class="text-sm font-semibold text-gray-900">Top Partners</h3>
        <p class="text-xs text-gray-400 mt-0.5">{{ totalPartners }} total</p>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-blue-50 to-indigo-50/80 border-b border-blue-100">
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-700">#</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-700">Partner</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-700">Sector</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-700">Status</th>
            <th class="px-4 py-2.5 text-left text-xs font-semibold text-blue-700">Agreements</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr
            v-for="(partner, idx) in paginatedPartners"
            :key="partner.name"
            class="hover:bg-gray-50 transition-colors"
          >
            <td class="px-4 py-2.5 text-sm text-gray-400 font-mono">{{ (currentPage - 1) * perPage + idx + 1 }}</td>
            <td class="px-4 py-2.5 text-sm font-medium text-gray-900">{{ partner.name }}</td>
            <td class="px-4 py-2.5 text-sm text-gray-600">{{ partner.sector }}</td>
            <td class="px-4 py-2.5">
              <span :class="badgeStyle(partner.status)" class="px-2 py-0.5 text-xs font-semibold rounded-full">
                {{ partner.status }}
              </span>
            </td>
            <td class="px-4 py-2.5 text-sm text-gray-600">{{ partner.agreements }}</td>
          </tr>
          <tr v-if="!paginatedPartners.length">
            <td colspan="5" class="px-4 py-10 text-center text-gray-400 text-sm">No partners found</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="partners.length > perPage" class="flex flex-col sm:flex-row items-center justify-between gap-4 px-4 py-3 border-t border-gray-100 bg-gray-50">
      <p class="text-sm text-gray-500">
        Showing
        <span class="font-semibold text-gray-700">{{ partners.length ? (currentPage - 1) * perPage + 1 : 0 }}</span>
        <span class="mx-1">&ndash;</span>
        <span class="font-semibold text-gray-700">{{ Math.min(currentPage * perPage, partners.length) }}</span>
        of
        <span class="font-semibold text-gray-700">{{ partners.length }}</span>
        partners
      </p>

      <div class="flex items-center gap-1">
        <button
          :disabled="currentPage <= 1"
          @click="currentPage = 1"
          class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
          title="First page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
          </svg>
        </button>
        <button
          :disabled="currentPage <= 1"
          @click="currentPage = Math.max(1, currentPage - 1)"
          class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
          title="Previous page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <template v-for="(p, i) in analyticsPages" :key="i">
          <span v-if="p === '...'" class="px-1.5 text-gray-400 text-sm select-none">...</span>
          <button
            v-else
            @click="currentPage = p"
            class="min-w-[36px] px-2.5 py-1.5 rounded-lg text-sm font-medium border transition-all duration-150"
            :class="
              p === currentPage
                ? 'bg-blue-600 text-white border-blue-600 shadow-sm shadow-blue-200'
                : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 hover:border-gray-300'
            "
          >
            {{ p }}
          </button>
        </template>

        <button
          :disabled="currentPage >= totalPages"
          @click="currentPage = Math.min(totalPages, currentPage + 1)"
          class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
          title="Next page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
        <button
          :disabled="currentPage >= totalPages"
          @click="currentPage = totalPages"
          class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
          title="Last page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";

export interface TopPartner {
  name: string;
  sector: string;
  status: string;
  agreements: number;
}

const props = defineProps<{
  partners: TopPartner[];
  totalPartners: number;
}>();

const currentPage = ref(1);
const perPage = 10;

const totalPages = computed(() => Math.max(1, Math.ceil(props.partners.length / perPage)));

const paginatedPartners = computed(() =>
  props.partners.slice((currentPage.value - 1) * perPage, currentPage.value * perPage)
);

const analyticsPages = computed(() => {
  const result: (number | "...")[] = [];
  const last = totalPages.value;
  const cur = currentPage.value;
  if (last <= 7) {
    for (let i = 1; i <= last; i++) result.push(i);
    return result;
  }
  result.push(1);
  if (cur > 3) result.push("...");
  const start = Math.max(2, cur - 1);
  const end = Math.min(last - 1, cur + 1);
  for (let i = start; i <= end; i++) result.push(i);
  if (cur < last - 2) result.push("...");
  result.push(last);
  return result;
});

function badgeStyle(status: string): string {
  const map: Record<string, string> = {
    Active: "bg-emerald-100 text-emerald-800",
    Inactive: "bg-gray-100 text-gray-600",
    Planning: "bg-blue-100 text-blue-800",
    Expiring: "bg-amber-100 text-amber-800",
    Expired: "bg-red-100 text-red-800",
    Lead: "bg-purple-100 text-purple-800",
    Churned: "bg-gray-200 text-gray-500",
  };
  return map[status] || "bg-gray-100 text-gray-600";
}
</script>

<style scoped>
.card-enter {
  animation: cardSlideUp 0.5s ease-out both;
}
@keyframes cardSlideUp {
  from { opacity: 0; transform: translateY(16px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
