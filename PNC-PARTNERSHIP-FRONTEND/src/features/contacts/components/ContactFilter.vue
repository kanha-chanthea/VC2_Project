<script setup lang="ts">
import { computed } from "vue";
import { usePermissionStore } from "../../../stores/permission";
import { useContactStore } from "../store";
import ExportDropdown from "../../../components/ui/ExportDropdown.vue";
import type { ExportColumn } from "../../../services/exportService";

const store = useContactStore();
const permissionStore = usePermissionStore();
const canAddContact = permissionStore.hasPermission('contact.create');

const emit = defineEmits<{
  (e: "add"): void;
}>();

const contactExportColumns: ExportColumn[] = [
  { header: 'Full Name', accessor: (r: any) => String(r.full_name ?? '') },
  { header: 'Email', accessor: (r: any) => String(r.email ?? '') },
  { header: 'Phone', accessor: (r: any) => Array.isArray(r.phone) ? r.phone.join(', ') : String(r.phone ?? '') },
  { header: 'Position', accessor: (r: any) => String(r.position ?? '') },
  { header: 'Partner', accessor: (r: any) => String(r.partner?.partner_name ?? '') },
  { header: 'Primary', accessor: (r: any) => r.is_primary ? 'Yes' : 'No' },
  { header: 'Status', accessor: (r: any) => String(r.status ?? '') },
];

const contactFilteredData = computed(() => store.filteredContacts as any[]);

const contactExportFilterDesc = computed(() => {
  const parts: string[] = [];
  if (store.filters.search) parts.push(`Search: ${store.filters.search}`);
  if (store.filters.position) parts.push(`Position: ${store.filters.position}`);
  if (store.filters.primary) parts.push(`Primary: ${store.filters.primary}`);
  if (store.filters.active) parts.push(`Active: ${store.filters.active}`);
  return parts.join(', ');
});

function onSearch(e: Event) {
  store.setFilters({
    search: (e.target as HTMLInputElement).value,
  });
}

function onPrimaryChange(e: Event) {
  store.setFilters({
    primary: (e.target as HTMLSelectElement).value,
  });
}

function onActiveChange(e: Event) {
  store.setFilters({
    active: (e.target as HTMLSelectElement).value,
  });
}

function onPositionChange(e: Event) {
  store.setFilters({
    position: (e.target as HTMLSelectElement).value,
  });
}

function clearFilters() {
  store.setFilters({ search: "", position: "", primary: "", active: "" });
}

const hasActiveFilters = computed(
  () =>
    store.filters.search ||
    store.filters.position ||
    store.filters.primary ||
    store.filters.active,
);

const filterCount = computed(() => {
  let count = 0;
  if (store.filters.search) count++;
  if (store.filters.position) count++;
  if (store.filters.primary) count++;
  if (store.filters.active) count++;
  return count;
});
</script>

<template>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
  <div class="rounded-2xl bg-white border border-slate-200/80 shadow-sm px-5 py-4 animate-slide-in">
    <div class="flex flex-col gap-3">
      <!-- Filter row -->
      <div class="flex flex-wrap items-center gap-2">
        <!-- Search input -->
        <div class="relative w-full sm:w-72 group">
          <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-slate-400 pointer-events-none transition-colors duration-200 group-focus-within:text-blue-500">search</span>
          <input
            type="text"
            :value="store.filters.search"
            @input="onSearch"
            placeholder="Search contacts by name, email, phone..."
            aria-label="Search contacts"
            class="border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 w-full bg-white placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300"
          />
        </div>

        <!-- Position filter -->
        <div class="relative">
          <select
            :value="store.filters.position"
            @change="onPositionChange"
            class="appearance-none border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 w-full sm:w-48 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300 cursor-pointer text-slate-700"
            aria-label="Filter by position"
          >
            <option value="">All Positions</option>
            <option v-for="name in store.uniquePositions" :key="name" :value="name">{{ name }}</option>
          </select>
          <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </div>

        <!-- Primary filter -->
        <div class="relative">
          <select
            :value="store.filters.primary"
            @change="onPrimaryChange"
            class="appearance-none border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 w-full sm:w-36 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300 cursor-pointer text-slate-700"
            aria-label="Filter by primary contact"
          >
            <option value="">All Priority</option>
            <option value="true">Primary</option>
            <option value="false">Secondary</option>
          </select>
          <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </div>

        <!-- Active filter -->
        <div class="relative">
          <select
            :value="store.filters.active"
            @change="onActiveChange"
            class="appearance-none border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 w-full sm:w-40 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300 cursor-pointer text-slate-700"
            aria-label="Filter by contact status"
          >
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="deactive">Inactive</option>
          </select>
          <svg
            class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </div>

        <!-- Clear filters -->
        <button v-if="hasActiveFilters" @click="clearFilters" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 hover:border-red-300 transition-all duration-200">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
          Clear
          <span class="ml-0.5 w-5 h-5 rounded-full bg-red-200 text-xs flex items-center justify-center font-semibold text-red-700">{{ filterCount }}</span>
        </button>

        <ExportDropdown
          module-name="Contacts"
          :columns="contactExportColumns"
          :filtered-data="contactFilteredData"
          :filter-description="contactExportFilterDesc"
        />

        <!-- Add Contact -->
        <button v-if="canAddContact" @click="emit('add')" class="ml-auto inline-flex items-center justify-center rounded-xl px-5 py-2.5 bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 shadow-sm hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/40 active:scale-[0.97]">
          <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          Add contact
        </button>
      </div>
    </div>
  </div>
</template>
