<template>
  <div class="space-y-6">
    <PartnerHeader :total-partners="totalPartners" :active-count="activeCount" />

    <div v-if="partnerStore.loading" class="flex items-center justify-center py-16">
      <svg class="animate-spin h-8 w-8 text-blue-500" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
      </svg>
      <span class="ml-3 text-slate-500 font-medium">Loading partners...</span>
    </div>

    <div v-else-if="partnerStore.error" class="bg-red-50 border border-red-200 rounded-2xl p-4 text-red-700">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-sm font-medium">{{ partnerStore.error }}</p>
        <button @click="partnerStore.clearError(); partnerStore.loadPartners()" class="ml-auto text-red-500 hover:text-red-700">
          Retry
        </button>
      </div>
    </div>

    <template v-else>
      <PartnerFilter
        :query="query"
        :status="status"
        :statuses="statuses"
        :partners="filteredPartners"
        @update:query="query = $event"
        @update:status="status = $event"
        @clear="clearFilters"
        @add="openCreateModal"
      />

      <div v-if="partnerStore.partners.length > 0">
        <Transition name="fade" mode="out-in">
          <div :key="`layout-${page}-${query}-${status}`">
            <div class="lg:hidden">
              <div class="space-y-4">
                <PartnerCardGrid
                  :rows="paginatedPartners"
                  :empty-message="emptyMessage"
                  @view="onViewPartner"
                  @edit="onEditPartner"
                  @delete="onDeletePartner"
                />

                <div v-if="filteredPartners.length > pageSize" class="animate-fade-in">
                  <PartnerPagination
                    :current-page="page"
                    :last-page="lastPage"
                    :total="filteredPartners.length"
                    :per-page="pageSize"
                    @page-change="page = $event"
                    @per-page-change="pageSize = $event"
                  />
                </div>
              </div>
            </div>

            <div class="hidden lg:flex lg:flex-row gap-4 xl:gap-6">
              <div class="flex-1 min-w-0 space-y-4">
                <PartnerTable
                  :rows="paginatedPartners"
                  :empty-message="emptyMessage"
                  @view="onViewPartner"
                  @edit="onEditPartner"
                  @delete="onDeletePartner"
                />

                <div v-if="filteredPartners.length > pageSize" class="animate-fade-in">
                  <PartnerPagination
                    :current-page="page"
                    :last-page="lastPage"
                    :total="filteredPartners.length"
                    :per-page="pageSize"
                    @page-change="page = $event"
                    @per-page-change="pageSize = $event"
                  />
                </div>
              </div>

              <div class="w-1/4 shrink-0">
                <div class="lg:sticky lg:top-6">
                  <SectorBreakdown :partners="filteredPartners" :total-partners="totalPartners" :active-count="activeCount" />
                </div>
              </div>
            </div>
          </div>
        </Transition>
      </div>

      <div v-else class="text-center py-16 text-slate-400">
        <p>No partners found in database.</p>
      </div>
    </template>

    <PartnerDetailModal
      :visible="detailModalVisible"
      :partner="viewingPartner"
      @close="closeDetailModal"
    />

    <PartnerFormModal
      :visible="formModalVisible"
      :saving="partnerStore.saving"
      :partner="editingPartner"
      @close="closeFormModal"
      @save="handleSave"
    />

    <!-- Delete Confirmation Modal -->
    <ConfirmDeleteModal
      :visible="deleteConfirmVisible"
      item-type="Partner"
      :item-name="deletingPartner?.name || ''"
      @close="deleteConfirmVisible = false; deletingPartner = null"
      @confirm="confirmDeletePartner"
    />

    <!-- Success toast (top-right, like Agreements page) -->
    <Transition name="toast-slide">
      <div
        v-if="toast.show"
        class="fixed top-24 right-6 z-[60] flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-lg backdrop-blur-sm transition-all duration-300"
        :class="toast.type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'"
      >
        <svg v-if="toast.type === 'success'" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
        <svg v-else class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-sm font-medium">{{ toast.message }}</p>
        <button @click="toast.show = false" class="ml-2 p-1 rounded-md hover:bg-white/10 transition-colors">
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { computed, ref, watch, onMounted, reactive } from 'vue';

import PartnerHeader from '../components/PartnerHeader.vue';
import PartnerFilter from '../components/PartnerFilter.vue';
import PartnerTable from '../components/PartnerTable.vue';
import PartnerCardGrid from '../components/PartnerCardGrid.vue';
import PartnerPagination from '../components/PartnerPagination.vue';
import SectorBreakdown from '../components/SectorBreakdown.vue';
import PartnerFormModal from '../components/PartnerFormModal.vue';
import PartnerDetailModal from '../components/PartnerDetailModal.vue';
import { usePartnerStore } from '../store';
import ConfirmDeleteModal from '../../../components/ConfirmDeleteModal.vue';
import type { Partner } from '../data/partners';
const partnerStore = usePartnerStore();

const query = ref('');
const status = ref<string>('');
const page = ref(1);
const pageSize = ref(10);
const lastPage = computed(() => Math.max(1, Math.ceil(filteredPartners.value.length / pageSize.value)));

const statuses = ['Active', 'Inactive', 'Expiring', 'Expired'];

onMounted(() => {
  partnerStore.loadPartners();
});

const threeMonthsFromNow = () => {
  const d = new Date()
  d.setMonth(d.getMonth() + 3)
  d.setHours(23, 59, 59, 999)
  return d
}

const displayStatus = (partner: { status: string; end_date?: string | null }) => {
  if (!partner.end_date) return partner.status
  const end = new Date(partner.end_date)
  if (isNaN(end.getTime())) return partner.status
  const now = new Date()
  if (end < now) return 'Expired'
  if (end <= threeMonthsFromNow()) return 'Expiring'
  return partner.status
}

const totalPartners = computed(() => partnerStore.totalPartners);
const activeCount = computed(() => partnerStore.activeCount);

const filteredPartners = computed(() => {
  const q = query.value.trim().toLowerCase();
  return partnerStore.partners.filter((p: Partner) => {
    const matchesQuery = !q
      ? true
      : [p.name, p.id, p.sector, p.industry].some((v) => v.toLowerCase().includes(q));

    const matchesStatus = !status.value ? true : displayStatus(p) === status.value;

    return matchesQuery && matchesStatus;
  });
});

const paginatedPartners = computed(() => {
  const start = (page.value - 1) * pageSize.value;
  const end = start + pageSize.value;
  return filteredPartners.value.slice(start, end);
});

const emptyMessage = computed(() => {
  const parts: string[] = [];
  if (query.value.trim()) parts.push(`matching "${query.value.trim()}"`);
  if (status.value) parts.push(`status ${status.value}`);
  return parts.length ? `No partners found ${parts.join(' and ')}.` : 'No partners found.';
});

const clearFilters = () => {
  query.value = '';
  status.value = '';
  page.value = 1;
};

watch([query, status, pageSize], () => {
  page.value = 1;
});

// Toast notification
const toast = reactive({ show: false, type: 'success' as 'success' | 'error', message: '' });
let toastTimer: ReturnType<typeof setTimeout> | null = null;

function showToast(type: 'success' | 'error', message: string) {
  if (toastTimer) clearTimeout(toastTimer);
  toast.type = type;
  toast.message = message;
  toast.show = true;
  toastTimer = setTimeout(() => { toast.show = false; }, 3500);
}

// Detail modal
const detailModalVisible = ref(false);
const viewingPartner = ref<Partner | null>(null);

const openDetailModal = (partner: Partner) => {
  viewingPartner.value = partner;
  detailModalVisible.value = true;
};

const closeDetailModal = () => {
  detailModalVisible.value = false;
  viewingPartner.value = null;
};

// Form modal (create/edit)
const formModalVisible = ref(false);
const editingPartner = ref<Partner | null>(null);

const openCreateModal = () => {
  editingPartner.value = null;
  formModalVisible.value = true;
};

const openEditModal = (partner: Partner) => {
  // Open modal immediately with list data
  editingPartner.value = partner;
  formModalVisible.value = true;
  // Fetch full data in background to refresh fields if available
  partnerStore.fetchPartnerById(partner.dbId).then((full) => {
    if (full) editingPartner.value = full;
  });
};

const closeFormModal = () => {
  formModalVisible.value = false;
  editingPartner.value = null;
};

const handleSave = async (data: Record<string, any>) => {
  if (editingPartner.value) {
    // Update existing partner
    const success = await partnerStore.updatePartner(editingPartner.value.dbId, data);
    if (success) {
      showToast('success', `Partner has been updated.`);
      query.value = '';
      closeFormModal();
    } else {
      showToast('error', 'Failed to update partner.');
    }
  } else {
    // Create new partner
    const success = await partnerStore.createPartner(data as any);
    if (success) {
      showToast('success', `Partner has been created.`);
      query.value = '';
      closeFormModal();
    } else {
      showToast('error', 'Failed to create partner.');
    }
  }
};

// Action handlers
const onViewPartner = (partner: Partner) => {
  openDetailModal(partner);
};

const onEditPartner = (partner: Partner) => {
  openEditModal(partner);
};

// Delete confirmation state
const deleteConfirmVisible = ref(false);
const deletingPartner = ref<Partner | null>(null);

const onDeletePartner = (partner: Partner) => {
  deletingPartner.value = partner;
  deleteConfirmVisible.value = true;
};

const confirmDeletePartner = async () => {
  if (!deletingPartner.value) return;
  const success = await partnerStore.removePartner(deletingPartner.value.dbId);
  deleteConfirmVisible.value = false;
  deletingPartner.value = null;
  if (success) {
    showToast('success', `Partner has been deleted.`);
    query.value = '';
  } else {
    showToast('error', 'Failed to delete partner.');
  }
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.modal-fade-enter-active { transition: opacity 0.2s ease; }
.modal-fade-leave-active { transition: opacity 0.15s ease; }
.modal-fade-enter-from, .modal-fade-leave-to { opacity: 0; }
.modal-scale-enter-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.modal-scale-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.modal-scale-enter-from { opacity: 0; transform: scale(0.95) translateY(8px); }
.modal-scale-leave-to { opacity: 0; transform: scale(0.95) translateY(8px); }

.toast-slide-enter-active { transition: all 0.3s ease-out; }
.toast-slide-leave-active { transition: all 0.2s ease-in; }
.toast-slide-enter-from { opacity: 0; transform: translateX(100px); }
.toast-slide-leave-to { opacity: 0; transform: translateX(100px); }
</style>
