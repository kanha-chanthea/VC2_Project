<script setup lang="ts">
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { usePermissionStore } from '../../../stores/permission';
import { usePartnerStore } from '../store';
import type { Partner } from '../data/partners';

const props = defineProps<{
  rows: Partner[];
  emptyMessage?: string;
}>();

const emit = defineEmits<{
  view: [partner: Partner];
  edit: [partner: Partner];
  delete: [partner: Partner];
}>();

const permissionStore = usePermissionStore();
const partnerStore = usePartnerStore();
const canEdit = permissionStore.hasPermission('partner.update');
const canDelete = permissionStore.hasPermission('partner.delete');
const canTrackStatus = permissionStore.hasPermission('edit-partner');

const updatingId = ref<number | null>(null);
const partnerStatuses = ['Active', 'Inactive'];

const isStatusLocked = (partner: Partner) => {
  return displayStatus(partner) === 'Expiring' || displayStatus(partner) === 'Expired';
};

const openMenuId = ref<number | null>(null);
const menuTop = ref(0);
const menuLeft = ref(0);

const toggleMenu = (id: number, event?: MouseEvent) => {
  if (openMenuId.value === id) {
    openMenuId.value = null;
    return;
  }
  if (event) {
    const rect = (event.currentTarget as HTMLElement).getBoundingClientRect();
    const menuHeight = 128;
    const menuWidth = 176;
    // Show above if not enough space below
    if (rect.bottom + 4 + menuHeight > window.innerHeight) {
      menuTop.value = Math.max(4, rect.top - 4 - menuHeight);
    } else {
      menuTop.value = rect.bottom + 4;
    }
    // Keep within viewport horizontally
    menuLeft.value = Math.min(rect.right - menuWidth, window.innerWidth - menuWidth - 8);
  }
  openMenuId.value = id;
};

const closeMenu = () => {
  openMenuId.value = null;
};

const onView = (partner: Partner) => {
  closeMenu();
  emit('view', partner);
};

const onEdit = (partner: Partner) => {
  closeMenu();
  emit('edit', partner);
};

const onDelete = (partner: Partner) => {
  closeMenu();
  emit('delete', partner);
};

const handleStatusChange = async (partner: Partner, newStatus: string) => {
  if (newStatus === displayStatus(partner)) return;
  updatingId.value = partner.dbId;
  await partnerStore.updatePartnerStatus(partner.dbId, newStatus);
  updatingId.value = null;
};

onMounted(() => document.addEventListener('click', closeMenu));
onUnmounted(() => document.removeEventListener('click', closeMenu));

const brokenImages = ref<Set<number>>(new Set());

const imgError = (dbId: number) => brokenImages.value.has(dbId);
const onImgError = (dbId: number) => { brokenImages.value.add(dbId); };

watch(() => props.rows, () => {
  brokenImages.value = new Set();
});

const threeMonthsFromNow = () => {
  const d = new Date();
  d.setMonth(d.getMonth() + 3);
  d.setHours(23, 59, 59, 999);
  return d;
};

const displayStatus = (partner: { status: string; end_date?: string | null }) => {
  if (!partner.end_date) return partner.status;
  const end = new Date(partner.end_date);
  if (isNaN(end.getTime())) return partner.status;
  const now = new Date();
  if (end < now) return 'Expired';
  if (end <= threeMonthsFromNow()) return 'Expiring';
  return partner.status;
};

const badgeStyle = (status: string) => {
  const map: Record<string, { dot: string; bg: string }> = {
    Active:   { dot: 'bg-emerald-500', bg: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' },
    Inactive: { dot: 'bg-slate-400',  bg: 'bg-slate-50 text-slate-600 ring-slate-500/20' },
    Expiring: { dot: 'bg-amber-500',  bg: 'bg-amber-50 text-amber-700 ring-amber-600/20' },
    Expired:  { dot: 'bg-red-500',    bg: 'bg-red-50 text-red-700 ring-red-600/20' },
  };
  return map[status] ?? { dot: 'bg-slate-400', bg: 'bg-slate-50 text-slate-600 ring-slate-500/20' };
};
</script>

<template>
  <div v-if="rows.length" class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
    <div
      v-for="partner in rows"
      :key="partner.id + partner.name"
      class="group relative bg-white rounded-xl border border-slate-200/70 shadow-sm hover:shadow-md hover:border-slate-300 transition-all duration-200 p-4"
    >
      <!-- Top row: avatar + name + action -->
      <div class="flex items-start gap-3">
        <!-- Avatar -->
        <div class="shrink-0">
          <div class="flex items-center justify-center w-10 h-10 rounded-full bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-100/50 overflow-hidden">
            <img
              v-if="!imgError(partner.dbId) && partner.avatarUrl"
              :src="partner.avatarUrl"
              :alt="partner.name"
              class="w-full h-full object-cover"
              @error="onImgError(partner.dbId)"
            />
            <svg v-else class="w-5 h-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
          </div>
        </div>

        <!-- Name & Sector -->
        <div class="flex-1 min-w-0">
          <h3 class="font-semibold text-slate-900 truncate text-sm sm:text-base group-hover:text-blue-700 transition-colors duration-200">
            {{ partner.name }}
          </h3>
          <p class="text-xs sm:text-sm text-slate-500 truncate mt-0.5">{{ partner.sector }}</p>
          <p v-if="partner.industry" class="text-xs text-slate-400 truncate mt-0.5 hidden sm:block">{{ partner.industry }}</p>
        </div>

        <!-- Action menu -->
        <div class="shrink-0 relative">
          <button
            @click.stop="toggleMenu(partner.dbId, $event)"
            class="w-7 h-7 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all"
            aria-label="Actions"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="5" r="1.5" />
              <circle cx="12" cy="12" r="1.5" />
              <circle cx="12" cy="19" r="1.5" />
            </svg>
          </button>
          <Teleport to="body">
            <div
              v-if="openMenuId === partner.dbId"
              @click.stop
              :style="{ position: 'fixed', top: menuTop + 'px', left: menuLeft + 'px', zIndex: 9999 }"
              class="w-44 rounded-xl bg-white border border-slate-200 shadow-lg py-1"
            >
              <button
                @click="onView(partner)"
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
                @click="onEdit(partner)"
                class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
              >
                <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit
              </button>
              <button
                v-if="canDelete"
                @click="onDelete(partner)"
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
      </div>

      <!-- Bottom row: Status + inline controls -->
      <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
        <!-- Status badge -->
        <div v-if="canTrackStatus && !isStatusLocked(partner)" class="relative inline-flex">
          <select
            :value="displayStatus(partner)"
            :disabled="updatingId === partner.dbId"
            @change="handleStatusChange(partner, ($event.target as HTMLSelectElement).value)"
            :class="[badgeStyle(displayStatus(partner)).bg, updatingId === partner.dbId ? 'opacity-50 cursor-wait' : 'cursor-pointer']"
            class="appearance-none inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm pr-7 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500/50"
          >
            <option v-for="s in partnerStatuses" :key="s" :value="s">{{ s }}</option>
          </select>
          <svg
            class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 w-3 h-3 text-current opacity-60"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
          </svg>
        </div>
        <span
          v-else
          :class="badgeStyle(displayStatus(partner)).bg"
          class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm"
        >
          {{ displayStatus(partner) }}
        </span>

        <!-- Quick action buttons -->
        <div class="flex items-center gap-1">
          <button
            @click.stop="onView(partner)"
            class="w-7 h-7 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all"
            title="View details"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </button>
          <button
            v-if="canEdit"
            @click.stop="onEdit(partner)"
            class="w-7 h-7 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-all"
            title="Edit partner"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
            </svg>
          </button>
          <button
            v-if="canDelete"
            @click.stop="onDelete(partner)"
            class="w-7 h-7 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all"
            title="Delete partner"
          >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
    <div class="py-16">
      <div class="text-center">
        <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
        </svg>
        <p class="text-sm text-slate-400">{{ emptyMessage ?? 'No partners found.' }}</p>
      </div>
    </div>
  </div>
</template>
