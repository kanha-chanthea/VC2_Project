<script setup lang="ts">
import { computed } from "vue";

const props = defineProps<{
  currentPage: number;
  lastPage: number;
  total: number;
  perPage: number;
}>();

const emit = defineEmits<{
  (e: "page-change", page: number): void;
  (e: "per-page-change", count: number): void;
}>();

const pages = computed(() => {
  const result: (number | "...")[] = [];
  const { currentPage, lastPage } = props;
  if (lastPage <= 7) {
    for (let i = 1; i <= lastPage; i++) result.push(i);
    return result;
  }

  result.push(1);
  if (currentPage > 3) result.push("...");

  const start = Math.max(2, currentPage - 1);
  const end = Math.min(lastPage - 1, currentPage + 1);
  for (let i = start; i <= end; i++) result.push(i);

  if (currentPage < lastPage - 2) result.push("...");
  result.push(lastPage);

  return result;
});

function goTo(page: number) {
  if (page >= 1 && page <= props.lastPage) emit("page-change", page);
}
</script>

<template>
  <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
    <p class="text-sm text-gray-500">
      Showing
      <span class="font-semibold text-gray-700">{{
        total ? (currentPage - 1) * perPage + 1 : 0
      }}</span>
      <span class="mx-1">&ndash;</span>
      <span class="font-semibold text-gray-700">{{
        Math.min(currentPage * perPage, total)
      }}</span>
      of
      <span class="font-semibold text-gray-700">{{ total }}</span>
      contacts
    </p>

    <div class="flex items-center gap-3">
      <!-- Per-page selector -->
      <div class="flex items-center gap-2">
        <label class="text-sm text-gray-500">Rows:</label>
        <select
          :value="perPage"
          @change="emit('per-page-change', Number(($event.target as HTMLSelectElement).value))"
          class="border border-gray-200 rounded-lg px-2.5 py-1.5 text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all duration-200"
        >
          <option :value="10">10</option>
          <option :value="25">25</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
      </div>

      <!-- Page buttons -->
      <div class="flex items-center gap-1">
        <button
          :disabled="currentPage <= 1"
          @click="goTo(currentPage - 1)"
          class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
          title="Previous page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>

        <template v-for="(p, i) in pages" :key="i">
          <span v-if="p === '...'" class="px-1.5 text-gray-400 text-sm select-none">...</span>
          <button
            v-else
            @click="goTo(p)"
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
          :disabled="currentPage >= lastPage"
          @click="goTo(currentPage + 1)"
          class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
          title="Next page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>
