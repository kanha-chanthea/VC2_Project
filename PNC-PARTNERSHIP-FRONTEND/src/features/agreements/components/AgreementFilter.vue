<template>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm px-4 sm:px-5 py-4 animate-slide-in">
    <div class="flex flex-col md:flex-row md:flex-wrap md:items-start lg:items-center md:justify-between gap-3">
      <div class="flex flex-col sm:flex-row sm:flex-wrap gap-3 w-full md:w-auto">
        <!-- Search input -->
        <div class="relative w-full sm:w-56 lg:w-72 group">
          <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-slate-400 pointer-events-none transition-colors duration-200 group-focus-within:text-blue-500">search</span>
          <input
            type="text"
            :value="search"
            @input="onSearch"
            placeholder="Search by title, partner, or ID..."
            aria-label="Search agreements"
            class="border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 w-full bg-white placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300"
          />
        </div>

        <!-- Status filter -->
        <div class="relative">
          <svg
            class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
          </svg>
          <select
            :value="status"
            @change="onStatusChange"
            class="appearance-none border border-slate-200 rounded-xl pl-10 pr-10 py-2.5 w-full sm:w-36 lg:w-40 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300 cursor-pointer text-slate-700"
            aria-label="Filter by status"
          >
            <option value="">All Statuses</option>
            <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
          </select>
          <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </div>

        <!-- Type filter -->
        <div class="relative">
          <svg
            class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
          </svg>
          <select
            :value="type"
            @change="onTypeChange"
            class="appearance-none border border-slate-200 rounded-xl pl-10 pr-10 py-2.5 w-full sm:w-40 lg:w-44 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300 cursor-pointer text-slate-700"
            aria-label="Filter by agreement category"
          >
            <option value="">All Categories</option>
            <option v-for="t in types" :key="t" :value="t">{{ t }}</option>
          </select>
          <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </div>

        <!-- Clear button -->
        <button
          v-if="search || status || type"
          type="button"
          class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 hover:border-red-300 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/20"
          title="Clear all filters"
          @click="$emit('clear')"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
          Clear
        </button>

        <ExportDropdown
          module-name="Agreements"
          :columns="agreementExportColumns"
          :filtered-data="agreementFilteredData"
          :filter-description="agreementExportFilterDesc"
        />
      </div>

      <div class="flex items-center gap-2.5 w-full sm:w-auto">
        <!-- Manage Categories button -->
        <button
          v-if="canManageCategories"
          type="button"
          class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 min-h-[44px] border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 hover:border-slate-300 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 active:scale-[0.97]"
          @click="$emit('manage-categories')"
        >
          <svg class="w-4 h-4 sm:mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
          </svg>
          <span class="hidden sm:inline">Categories</span>
        </button>
        
        <!-- Add Agreement button -->
        <button
          v-if="canAddAgreement"
          type="button"
          class="flex-1 sm:flex-none inline-flex items-center justify-center rounded-xl px-5 py-2.5 min-h-[44px] bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 shadow-sm hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/40 active:scale-[0.97]"
          @click="$emit('add')"
        >
          <svg class="w-4 h-4 sm:mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span class="hidden sm:inline">Add agreement</span>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { usePermissionStore } from '../../../stores/permission';
import { computed, ref, onMounted } from 'vue';
import { agreementStatuses } from '../data/agreements';
import { useAgreementStore } from '../store';
import ExportDropdown from '../../../components/ui/ExportDropdown.vue';
import type { ExportColumn } from '../../../services/exportService';
import apiClient from '../../../services/api';

const props = defineProps<{
  search: string;
  status: string;
  type: string;
  totalFiltered?: number;
}>();

const emit = defineEmits<{
  (e: 'update:search', v: string): void;
  (e: 'update:status', v: string): void;
  (e: 'update:type', v: string): void;
  (e: 'add'): void;
  (e: 'clear'): void;
  (e: 'manage-categories'): void;
}>();

const permissionStore = usePermissionStore();
const canAddAgreement = permissionStore.hasPermission('agreement.create');
const canManageCategories = permissionStore.hasPermission('category.manage');

defineExpose({});
const store = useAgreementStore();

const statuses = agreementStatuses;
const types = ref<string[]>([]);

async function loadAgreementTypes() {
  try {
    const res = await apiClient.get('/lookups/agreement_type');
    types.value = res?.data?.data ?? [];
  } catch (e) {
    console.error('Failed to load agreement types:', e);
  }
}

onMounted(() => {
  loadAgreementTypes();
});

const agreementExportColumns: ExportColumn[] = [
  { header: 'ID', accessor: (r: any) => String(r.id ?? '') },
  { header: 'Title', accessor: (r: any) => String(r.title ?? '') },
  { header: 'Type', accessor: (r: any) => String(r.type ?? '') },
  { header: 'Partner', accessor: (r: any) => String(r.partnerName ?? '') },
  { header: 'Status', accessor: (r: any) => String(r.status ?? '') },
  { header: 'Start Date', accessor: (r: any) => String(r.startDate ?? '') },
  { header: 'End Date', accessor: (r: any) => String(r.endDate ?? '') },
  { header: 'Created by', accessor: (r: any) => String(r.owner ?? '') },
];

const agreementFilteredData = computed(() => store.filteredAgreements as any[]);

const agreementExportFilterDesc = computed(() => {
  const parts: string[] = [];
  if (props.search) parts.push(`Search: ${props.search}`);
  if (props.status) parts.push(`Status: ${props.status}`);
  if (props.type) parts.push(`Type: ${props.type}`);
  return parts.join(', ');
});

function onSearch(e: Event) {
  emit('update:search', (e.target as HTMLInputElement).value);
}

function onStatusChange(e: Event) {
  emit('update:status', (e.target as HTMLSelectElement).value);
}

function onTypeChange(e: Event) {
  emit('update:type', (e.target as HTMLSelectElement).value);
}
</script>
