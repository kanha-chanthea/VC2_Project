<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { usePermissionStore } from '../../../stores/permission';
import { useAgreementStore } from '../store';
import EmptyState from '../../../components/ui/EmptyState.vue';
import type { Agreement } from '../data/agreements';
import { agreementStatuses } from '../data/agreements';

const manualStatuses = agreementStatuses.filter(s => s !== 'Expiring' && s !== 'Expired' && s !== 'Renewed');

const props = defineProps<{
  rows: Agreement[];
  emptyMessage?: string;
}>();

const emit = defineEmits<{
  view: [agreement: Agreement];
  edit: [agreement: Agreement];
  delete: [agreement: Agreement];
}>();

const permissionStore = usePermissionStore();
const agreementStore = useAgreementStore();
const canEdit = permissionStore.hasPermission('agreement.update');
const canDelete = permissionStore.hasPermission('agreement.delete');
const canTrackStatus = permissionStore.hasPermission('track-agreement-status');

const updatingId = ref<number | null>(null);

const openDropdownIndex = ref<number | null>(null);

const toggleDropdown = (index: number) => {
  openDropdownIndex.value = openDropdownIndex.value === index ? null : index;
};

const closeDropdown = () => {
  openDropdownIndex.value = null;
};

const menuTop = ref(0)
const menuLeft = ref(0)

const toggleMenu = (id: number, event?: MouseEvent) => {
  if (openDropdownIndex.value === id) {
    openDropdownIndex.value = null;
    return;
  }
  if (event) {
    const rect = (event.currentTarget as HTMLElement).getBoundingClientRect()
    const menuHeight = 128
    const menuWidth = 176
    // Show above if not enough space below
    if (rect.bottom + 4 + menuHeight > window.innerHeight) {
      menuTop.value = Math.max(4, rect.top - 4 - menuHeight)
    } else {
      menuTop.value = rect.bottom + 4
    }
    // Keep within viewport horizontally
    menuLeft.value = Math.min(rect.right - menuWidth, window.innerWidth - menuWidth - 8)
  }
  openDropdownIndex.value = id;
};

const closeMenu = () => {
  openDropdownIndex.value = null;
};

onMounted(() => document.addEventListener('click', closeMenu))
onUnmounted(() => document.removeEventListener('click', closeMenu))

const onView = (agreement: Agreement) => {
  emit('view', agreement);
};

const onEdit = (agreement: Agreement) => {
  emit('edit', agreement);
};

const onDelete = (agreement: Agreement) => {
  emit('delete', agreement);
};

const autoManagedStatuses = ['Expiring', 'Expired', 'Renewed'];

const handleStatusChange = async (agreement: Agreement, newStatus: string) => {
  if (newStatus === agreement.status) return;
  if (autoManagedStatuses.includes(newStatus)) return;
  updatingId.value = agreement.dbId;
  await agreementStore.updateAgreementStatus(agreement.dbId, newStatus as any);
  updatingId.value = null;
};

const badgeStyle = (status: string) => ({
  dot: status === 'Active' ? 'bg-emerald-500'
    : status === 'Draft' ? 'bg-slate-400'
    : status === 'Expired' ? 'bg-red-500'
    : status === 'Expiring' ? 'bg-amber-500'
    : status === 'Renewed' ? 'bg-blue-500'
    : status === 'Inactive' ? 'bg-slate-400'
    : status === 'Terminated' ? 'bg-rose-500'
    : 'bg-slate-400',
  bg: status === 'Active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'
    : status === 'Draft' ? 'bg-slate-50 text-slate-600 ring-slate-500/20'
    : status === 'Expired' ? 'bg-red-50 text-red-700 ring-red-600/20'
    : status === 'Expiring' ? 'bg-amber-50 text-amber-700 ring-amber-600/20'
    : status === 'Renewed' ? 'bg-blue-50 text-blue-700 ring-blue-600/20'
    : status === 'Inactive' ? 'bg-slate-50 text-slate-600 ring-slate-500/20'
    : status === 'Terminated' ? 'bg-rose-50 text-rose-700 ring-rose-600/20'
    : 'bg-slate-50 text-slate-600 ring-slate-500/20',
});

const typeBadgeColors: Record<string, string> = {
  'Partnership Agreement (MoU)': 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
  'Sponsorship Agreement': 'bg-amber-50 text-amber-700 ring-amber-600/20',
  'In-kind Donation Agreement': 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
  'In cash Donation Agreement': 'bg-green-50 text-green-700 ring-green-600/20',
  'Grant Agreement': 'bg-teal-50 text-teal-700 ring-teal-600/20',
  'Service Agreement': 'bg-cyan-50 text-cyan-700 ring-cyan-600/20',
  'Internship Agreement': 'bg-sky-50 text-sky-700 ring-sky-600/20',
  'Recruitment Agreement': 'bg-blue-50 text-blue-700 ring-blue-600/20',
  'Scholarship Agreement': 'bg-violet-50 text-violet-700 ring-violet-600/20',
  'Training Agreement': 'bg-purple-50 text-purple-700 ring-purple-600/20',
  'Consultancy Agreement': 'bg-pink-50 text-pink-700 ring-pink-600/20',
  'Collaboration Agreement': 'bg-rose-50 text-rose-700 ring-rose-600/20',
};

function getTypeBadgeClass(type: string): string {
  return typeBadgeColors[type] || 'bg-slate-50 text-slate-600 ring-slate-500/20';
}


</script>

<template>
  <div class="table-container bg-white border border-slate-200/80 rounded-2xl shadow-sm">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-blue-50 to-indigo-50/80 border-b border-blue-100">
            <th class="text-left px-6 py-4 text-sm font-semibold text-blue-700">
              Title
            </th>
            <th class="text-left w-[28%] px-6 py-4 text-sm font-semibold text-blue-700">Types</th>
            <th class="text-left w-[20%] px-6 py-4 text-sm font-semibold text-blue-700">Partner name</th>
            <th class="text-center w-[12%] px-6 py-4 text-sm font-semibold text-blue-700">Status</th>
            <th class="text-center w-[10%] px-6 py-4 text-sm font-semibold text-blue-700">Action</th>
          </tr>
        </thead>

        <tbody v-if="rows.length" class="divide-y divide-slate-100/80">
          <tr
            v-for="(agreement, index) in rows"
            :key="agreement.id"
            class="group transition-all duration-150"
            :class="[
              index % 2 === 0 ? 'bg-white' : 'bg-slate-50/40',
              'hover:bg-blue-50/40'
            ]"
          >
            <td class="px-3 xl:px-5 py-3 max-w-0">
              <div class="min-w-0">
                <div class="font-medium text-slate-900 truncate group-hover:text-blue-700 transition-colors duration-200 text-sm">
                  {{ agreement.title }}
                </div>
              </div>
            </td>
            <td class="px-3 xl:px-5 py-3 truncate max-w-0">
              <span
                class="inline-flex items-center w-fit px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm"
                :class="getTypeBadgeClass(agreement.type)"
              >
                {{ agreement.type }}
              </span>
            </td>
            <td class="px-3 xl:px-5 py-3 truncate max-w-0">
              <div class="min-w-0">
                <span class="text-slate-700 text-sm font-medium truncate block">{{ agreement.partnerName }}</span>
              </div>
            </td>
            <td class="px-3 xl:px-5 py-3 text-center">
              <div v-if="!autoManagedStatuses.includes(agreement.status)" class="relative inline-flex">
                <select
                  :value="agreement.status"
                  :disabled="updatingId === agreement.dbId"
                  @change="handleStatusChange(agreement, ($event.target as HTMLSelectElement).value)"
                  :class="[badgeStyle(agreement.status).bg, updatingId === agreement.dbId ? 'opacity-50 cursor-wait' : 'cursor-pointer']"
                  class="appearance-none inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm pr-6 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500/50"
                >
                  <option
                    v-for="s in manualStatuses"
                    :key="s"
                    :value="s"
                    :class="badgeStyle(s).bg"
                    class="text-xs font-medium"
                  >
                    {{ s }}
                  </option>
                </select>
                <svg
                  class="pointer-events-none absolute right-1.5 top-1/2 -translate-y-1/2 w-3 h-3 text-current opacity-60"
                  fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
              </div>
              <span
                v-else
                :class="badgeStyle(agreement.status).bg"
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm"
              >
                {{ agreement.status }}
              </span>
            </td>
            <td class="text-center px-3 xl:px-5 py-3">
              <div class="relative inline-block text-left">
                <button
                  @click.stop="toggleMenu(agreement.dbId, $event)"
                  class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all"
                >
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="5" r="1.5" />
                    <circle cx="12" cy="12" r="1.5" />
                    <circle cx="12" cy="19" r="1.5" />
                  </svg>
                </button>
                <Teleport to="body">
                  <div
                    v-if="openDropdownIndex === agreement.dbId"
                    @click.stop
                    :style="{ position: 'fixed', top: menuTop + 'px', left: menuLeft + 'px', zIndex: 9999 }"
                    class="w-44 rounded-xl bg-white border border-slate-200 shadow-lg py-1"
                  >
                    <button
                      @click="closeMenu(); onView(agreement)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                      View Details
                    </button>
                    <button
                      v-if="canEdit"
                      @click="closeMenu(); onEdit(agreement)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                      </svg>
                      Edit
                    </button>
                    <button
                      v-if="canDelete"
                      @click="closeMenu(); onDelete(agreement)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                      </svg>
                      Delete
                    </button>
                  </div>
                </Teleport>
              </div>
            </td>
          </tr>
        </tbody>

        <tbody v-else>
          <tr>
            <td :colspan="5" class="p-0">
              <div class="py-16">
                <EmptyState :title="emptyMessage ?? 'No agreements found.'" />
              </div>
            </td>
          </tr>
        </tbody>
      </table>
  </div>
</template>

<style scoped>
.table-container {
  overflow: visible;
}

.table-container table {
  border-collapse: separate;
  border-spacing: 0;
}

.table-container table thead tr:first-child th:first-child {
  border-top-left-radius: 16px;
}

.table-container table thead tr:first-child th:last-child {
  border-top-right-radius: 16px;
}

.table-container table tbody tr:last-child td:first-child {
  border-bottom-left-radius: 16px;
}

.table-container table tbody tr:last-child td:last-child {
  border-bottom-right-radius: 16px;
}
</style>
