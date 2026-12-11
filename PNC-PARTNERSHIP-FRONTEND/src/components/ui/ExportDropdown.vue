<template>
  <div ref="dropdownRef" class="relative">
    <button
      type="button"
      ref="triggerRef"
      :disabled="loading"
      :class="[
        'inline-flex items-center justify-center rounded-xl text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 active:scale-[0.97] disabled:opacity-60 disabled:cursor-not-allowed disabled:active:scale-100',
        variant === 'header'
          ? 'px-4 py-2 border border-emerald-200 text-emerald-700 hover:bg-emerald-50 hover:border-emerald-300 shadow-sm'
          : 'px-3 py-2 bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm hover:shadow-md'
      ]"
      @click="toggleDropdown"
    >
      <svg v-if="loading" class="animate-spin -ml-1 mr-1.5 h-3.5 w-3.5" :class="variant === 'header' ? 'text-slate-400' : 'text-white'" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
      </svg>
      <svg v-else class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
      </svg>
      {{ loading ? 'Exporting...' : buttonLabel }}
    </button>

    <Teleport to="body">
      <Transition name="dropdown">
        <div
          v-if="open"
          :style="dropdownStyle"
          class="fixed w-48 bg-white rounded-xl border border-slate-200/80 shadow-lg shadow-slate-900/10 z-[9999] py-1.5"
          @click.stop
          @mouseenter="open = true"
        >
          <div class="px-3 pb-1">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Export Current Filter</p>
          </div>
          <button
            v-for="fmt in formats"
            :key="fmt.key"
            @click="handleExport(fmt.key)"
            class="flex items-center gap-3 w-full px-4 py-2 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors text-left"
          >
            <span v-html="fmt.icon" class="w-4 h-4 shrink-0 flex items-center justify-center" />
            <span>{{ fmt.label }}</span>
          </button>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { ExportService, type ExportColumn } from '../../services/exportService';

const props = withDefaults(defineProps<{
  moduleName: string;
  columns: ExportColumn[];
  filteredData?: Record<string, any>[];
  filterDescription?: string;
  variant?: 'default' | 'header';
}>(), {
  filteredData: () => [],
  variant: 'default',
});

const open = ref(false);
const loading = ref(false);
const dropdownRef = ref<HTMLElement | null>(null);
const triggerRef = ref<HTMLElement | null>(null);

const buttonLabel = 'Export';

const formats = [
  {
    key: 'pdf' as const,
    label: 'PDF',
    icon: '<svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>',
  },
  {
    key: 'excel' as const,
    label: 'Excel',
    icon: '<svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" /></svg>',
  },
  {
    key: 'doc' as const,
    label: 'Word',
    icon: '<svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>',
  },
  {
    key: 'csv' as const,
    label: 'CSV',
    icon: '<svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>',
  },
];

const dropdownStyle = computed(() => {
  if (!open.value || !triggerRef.value) return {};
  const rect = triggerRef.value.getBoundingClientRect();
  return {
    top: `${rect.bottom + 6}px`,
    right: `${window.innerWidth - rect.right}px`,
  };
});

function toggleDropdown() {
  if (!loading.value) open.value = !open.value;
}

async function handleExport(format: 'csv' | 'excel' | 'doc' | 'pdf') {
  open.value = false;
  loading.value = true;

  try {
    await ExportService.export({
      moduleName: props.moduleName,
      title: `${props.moduleName} Report (Filtered)`,
      columns: props.columns,
      data: props.filteredData!,
      format,
      filters: props.filterDescription || undefined,
      exportType: 'filtered',
    });
  } catch (err: any) {
    console.error('Export failed:', err);
    const msg = err?.message || 'Unknown error';
    alert(`Export failed: ${msg}\n\nPlease try again or contact support if the issue persists.`);
  } finally {
    loading.value = false;
  }
}

function onDocumentClick(e: MouseEvent) {
  if (open.value && dropdownRef.value && !dropdownRef.value.contains(e.target as Node)) {
    open.value = false;
  }
}

onMounted(() => document.addEventListener('click', onDocumentClick));
onUnmounted(() => document.removeEventListener('click', onDocumentClick));
</script>

<style scoped>
.dropdown-enter-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.dropdown-leave-active { transition: opacity 0.1s ease, transform 0.1s ease; }
.dropdown-enter-from { opacity: 0; transform: scale(0.95) translateY(-4px); }
.dropdown-leave-to { opacity: 0; transform: scale(0.95) translateY(-4px); }
</style>
