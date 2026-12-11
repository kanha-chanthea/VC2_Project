<template>
  <div
    class="flex flex-col sm:flex-row items-center justify-between gap-4 py-2"
  >
    <!-- Left: Showing X – Y of Z agreements -->
    <p class="text-sm text-gray-500 leading-8">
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
      agreements
    </p>

    <!-- Right: Rows per page + Pagination buttons -->
    <div class="flex items-center gap-3">
      <!-- Rows Per Page Selector -->
      <div class="flex items-center gap-2">
        <label class="text-sm text-gray-500 whitespace-nowrap">Rows:</label>
        <select
          :value="perPage"
          @change="
            $emit('per-page-change', Number(($event.target as HTMLSelectElement).value))
          "
          class="w-[70px] border border-gray-200 rounded-lg px-2.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all duration-200 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22%239ca3af%22%3e%3cpath fill-rule=%22evenodd%22 d=%22M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z%22 clip-rule=%22evenodd%22/%3e%3c/svg%3e')] bg-[length:16px] bg-[right_8px_center] bg-no-repeat pr-8"
        >
          <option :value="10">10</option>
          <option :value="25">25</option>
          <option :value="50">50</option>
          <option :value="100">100</option>
        </select>
      </div>

      <!-- Pagination Buttons -->
      <div class="flex items-center gap-1">
        <!-- Previous Page -->
        <button
          :disabled="currentPage <= 1"
          @click="goTo(currentPage - 1)"
          class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed enabled:hover:bg-blue-50 enabled:hover:text-blue-600 enabled:hover:shadow-sm"
          :class="
            currentPage <= 1
              ? 'text-gray-300'
              : 'text-gray-500 cursor-pointer'
          "
          title="Previous page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
          </svg>
        </button>

        <!-- Current Page Number -->
        <span
          class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-sm font-semibold shadow-md shadow-blue-200"
        >
          {{ currentPage }}
        </span>

        <!-- Next Page -->
        <button
          :disabled="currentPage >= lastPage"
          @click="goTo(currentPage + 1)"
          class="w-10 h-10 rounded-xl border border-gray-200 bg-white flex items-center justify-center transition-all duration-200 disabled:bg-gray-100 disabled:cursor-not-allowed enabled:hover:bg-blue-50 enabled:hover:text-blue-600 enabled:hover:shadow-sm"
          :class="
            currentPage >= lastPage
              ? 'text-gray-300'
              : 'text-gray-500 cursor-pointer'
          "
          title="Next page"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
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

function goTo(page: number) {
  if (page >= 1 && page <= props.lastPage) emit("page-change", page);
}
</script>
