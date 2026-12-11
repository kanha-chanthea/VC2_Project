<template>
  <div class="w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gray-50 border-b border-gray-200">
            <th
              v-for="col in columns"
              :key="col.key"
              :style="col.width ? { width: col.width } : {}"
              class="px-4 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider"
              :class="{ 'cursor-pointer select-none hover:text-gray-700': col.sortable }"
              @click="col.sortable && toggleSort(col.key)"
            >
              <div class="flex items-center gap-1">
                {{ col.label }}
                <span v-if="col.sortable && sortKey === col.key" class="text-xs text-blue-500">{{ sortDir === 'asc' ? '\u2191' : '\u2193' }}</span>
              </div>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-if="!rows.length">
            <td :colspan="columns.length" class="px-4 py-12 text-center">
              <div class="flex flex-col items-center gap-2 text-gray-400">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                <p class="text-sm font-medium">{{ emptyText }}</p>
              </div>
            </td>
          </tr>
          <tr
            v-for="(row, rowIdx) in sortedRows"
            :key="rowIdx"
            class="hover:bg-gray-50 transition-colors"
          >
            <td v-for="col in columns" :key="col.key" class="px-4 py-3 text-sm text-gray-700">
              <slot :name="`cell-${col.key}`" :row="row" :value="getNestedValue(row, col.key)">
                {{ getNestedValue(row, col.key) }}
              </slot>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-if="$slots.footer" class="border-t border-gray-200 px-4 py-3 bg-gray-50">
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";

export interface TableColumn {
  key: string;
  label: string;
  sortable?: boolean;
  width?: string;
}

interface Props {
  columns: TableColumn[];
  rows: Record<string, any>[];
  emptyText?: string;
}

const props = withDefaults(defineProps<Props>(), {
  emptyText: "No data available",
});

const sortKey = ref<string>("");
const sortDir = ref<"asc" | "desc">("asc");

function toggleSort(key: string): void {
  if (sortKey.value === key) {
    sortDir.value = sortDir.value === "asc" ? "desc" : "asc";
  } else {
    sortKey.value = key;
    sortDir.value = "asc";
  }
}

function getNestedValue(obj: any, path: string): any {
  return path.split(".").reduce((acc, part) => (acc != null ? acc[part] : ""), obj);
}

const sortedRows = computed(() => {
  if (!sortKey.value) return props.rows;
  return [...props.rows].sort((a, b) => {
    const aVal = getNestedValue(a, sortKey.value);
    const bVal = getNestedValue(b, sortKey.value);
    const cmp = String(aVal).localeCompare(String(bVal), undefined, { numeric: true });
    return sortDir.value === "asc" ? cmp : -cmp;
  });
});
</script>
