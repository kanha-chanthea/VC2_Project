<template>
  <div class="bg-white rounded-2xl border border-slate-200/70 px-5 py-4 shadow-sm">
    <div class="flex flex-col sm:flex-row items-center gap-3 w-full flex-wrap">
      <!-- Search -->
      <div class="relative w-full sm:w-72 group">
        <input
          :value="searchQuery"
          @input="onSearchInput"
          type="text"
          placeholder="Search partner by name, sector, industry..."
          class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 bg-slate-50/50 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 focus:bg-white transition-all duration-200 hover:border-slate-300 hover:bg-white text-sm"
        />
        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
      </div>

      <!-- Status filter -->
      <div class="relative shrink-0">
        <svg
          class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
          fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
        </svg>
        <select
          :value="statusFilter"
          @change="onStatusChange"
          class="appearance-none border border-slate-200 rounded-xl pl-10 pr-9 py-2.5 bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 focus:bg-white transition-all text-sm text-slate-700 cursor-pointer hover:border-slate-300 hover:bg-white min-w-[150px]"
          aria-label="Filter by partner status"
        >
          <option value="">All Statuses</option>
          <option v-for="s in statusOptions" :key="s" :value="s">{{ s }}</option>
        </select>
        <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
      </div>

      <!-- Activity type filter -->
      <div class="relative shrink-0">
        <select
          :value="activityTypeFilter"
          @change="onActivityTypeChange"
          class="appearance-none border border-slate-200 rounded-xl pl-3.5 pr-9 py-2.5 bg-slate-50/50 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-400 focus:bg-white transition-all text-sm text-slate-700 cursor-pointer hover:border-slate-300 hover:bg-white min-w-[160px]"
        >
          <option value="">All Activity Types</option>
          <option v-for="t in activityTypeOptions" :key="t" :value="t">{{ t }}</option>
        </select>
        <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
        </svg>
      </div>

      <!-- Clear filters -->
      <button
        v-if="hasActiveFilters"
        @click="$emit('clear-filters')"
        class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 hover:border-red-300 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/20"
      >
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
        Clear
      </button>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'

const props = defineProps<{
  searchQuery: string
  statusFilter: string
  statusOptions: string[]
  activityTypeFilter: string
  activityTypeOptions: string[]
}>()

const emit = defineEmits<{
  (e: 'update:search-query', v: string): void
  (e: 'update:status-filter', v: string): void
  (e: 'update:activity-type-filter', v: string): void
  (e: 'clear-filters'): void
}>()

const hasActiveFilters = computed(() =>
  Boolean(props.searchQuery || props.statusFilter || props.activityTypeFilter)
)

function onSearchInput(e: Event) {
  emit('update:search-query', (e.target as HTMLInputElement).value)
}

function onStatusChange(e: Event) {
  emit('update:status-filter', (e.target as HTMLSelectElement).value)
}

function onActivityTypeChange(e: Event) {
  emit('update:activity-type-filter', (e.target as HTMLSelectElement).value)
}
</script>
