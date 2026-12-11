<template>
  <div class="space-y-6 animate-fade-in">
    <!-- Header -->
    <AgreementHeader />

    <!-- Filters -->
    <AgreementFilter
      :search="store.filters.search"
      :status="store.filters.status"
      :type="store.filters.type"
      :total-filtered="store.filteredAgreements.length"
      @update:search="store.setFilters({ search: $event })"
      @update:status="store.setFilters({ status: $event })"
      @update:type="store.setFilters({ type: $event })"
      @add="handleAdd"
      @clear="clearFilters"
      @manage-categories="openCategoryManager"
    />

    <!-- Loading state -->
    <div
      v-if="store.loading"
      class="bg-white rounded-xl shadow-sm border border-gray-200 p-16 flex flex-col items-center justify-center animate-pulse-soft"
    >
      <svg
        class="animate-spin h-8 w-8 text-blue-500 mb-4"
        fill="none"
        viewBox="0 0 24 24"
      >
        <circle
          class="opacity-25"
          cx="12"
          cy="12"
          r="10"
          stroke="currentColor"
          stroke-width="4"
        />
        <path
          class="opacity-75"
          fill="currentColor"
          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
        />
      </svg>
      <p class="text-gray-500 font-medium">Loading agreements...</p>
      <p class="text-gray-400 text-sm mt-1">Fetching your agreement portfolio</p>
    </div>

    <!-- Error state -->
    <div
      v-else-if="store.error"
      class="bg-red-50 border border-red-200 rounded-xl p-5 text-red-700 animate-slide-in"
    >
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="flex-1">
          <p class="font-medium">Something went wrong</p>
          <p class="text-sm text-red-600/80 mt-0.5">{{ store.error }}</p>
        </div>
        <button
          @click="store.loadAgreements()" title="Retry loading"
          class="text-sm font-medium text-red-700 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-1.5 rounded-lg transition-colors"
        >
          Retry
        </button>
      </div>
    </div>

    <!-- Empty state -->
    <div
      v-else-if="store.filteredAgreements.length === 0 && !store.loading"
      class="bg-white rounded-xl shadow-sm border border-gray-200 p-16 flex flex-col items-center justify-center text-center animate-fade-in"
    >
      <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-5">
        <svg
          class="w-8 h-8 text-slate-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"
          />
        </svg>
      </div>
      <p class="text-gray-900 font-semibold text-lg">No agreements found</p>
      <p class="text-gray-500 text-sm mt-1 max-w-sm">
        <template v-if="store.filters.search || store.filters.status || store.filters.type">
          Try adjusting your search or filter criteria to find what you're looking for.
        </template>
        <template v-else>
          No agreements have been created yet. Add your first agreement to get started.
        </template>
      </p>
      <button
        v-if="store.filters.search || store.filters.status || store.filters.type"
        @click="clearFilters"
        class="mt-5 text-sm font-medium text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg transition-colors"
      >
        Clear all filters
      </button>
    </div>

    <!-- Table + Breakdown sidebar -->
    <template v-else>
      <Transition name="fade" mode="out-in">
        <div :key="`${store.pagination.currentPage}-${store.filters.search}-${store.filters.status}-${store.filters.type}`">
          <!-- ===== CARD GRID: visible on < lg screens (below 1024px) ===== -->
          <div class="lg:hidden space-y-4">
            <AgreementTable
              :rows="store.paginatedAgreements"
              :empty-message="emptyMessage"
              @view="handleView"
              @edit="handleEdit"
              @delete="handleDelete"
            />

            <div v-if="store.lastPage > 1" class="animate-fade-in">
              <AgreementPagination
                :current-page="store.pagination.currentPage"
                :last-page="store.lastPage"
                :total="store.totalFiltered"
                :per-page="store.pagination.perPage"
                @page-change="store.setPage"
                @per-page-change="store.setPerPage"
              />
            </div>
          </div>

          <!-- ===== TABLE + SIDEBAR: visible on lg+ screens (1024px+) ===== -->
          <div class="hidden lg:flex lg:flex-row gap-4 xl:gap-6">
            <div class="flex-1 min-w-0 space-y-4">
              <AgreementTable
                :rows="store.paginatedAgreements"
                :empty-message="emptyMessage"
                @view="handleView"
                @edit="handleEdit"
                @delete="handleDelete"
              />

              <div v-if="store.lastPage > 1" class="animate-fade-in">
                <AgreementPagination
                  :current-page="store.pagination.currentPage"
                  :last-page="store.lastPage"
                  :total="store.totalFiltered"
                  :per-page="store.pagination.perPage"
                  @page-change="store.setPage"
                  @per-page-change="store.setPerPage"
                />
              </div>
            </div>

            <div class="w-1/4 shrink-0">
              <div class="lg:sticky lg:top-6">
                <AgreementBreakdown
                  :total-count="store.agreements.length"
                  :active-count="store.totalActive"
                  :category-summary="categorySummary"
                />
              </div>
            </div>
          </div>
        </div>
      </Transition>
    </template>

    <!-- Category Manager modal -->
    <AgreementCategoryManager
      :visible="categoryManagerVisible"
      @close="closeCategoryManager"
      @updated="handleCategoryUpdated"
    />

    <!-- Detail slide-over modal -->
    <AgreementDetailModal
      :visible="detailModalVisible"
      :agreement="selectedAgreement"
      @close="closeDetailModal"
    />

    <!-- Add/Edit Form modal -->
    <AgreementFormModal
      :visible="formModalVisible"
      :agreement="editingAgreement"
      :saving="isSaving"
      @close="closeFormModal"
      @save="handleSave"
    />

    <!-- Delete Confirmation Modal -->
    <ConfirmDeleteModal
      :visible="deleteConfirmVisible"
      item-type="Agreement"
      :item-name="deletingAgreement?.title || ''"
      @close="deleteConfirmVisible = false; deletingAgreement = null"
      @confirm="confirmDelete"
    />

    <!-- Success toast -->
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
import { computed, onMounted, onUnmounted, ref, reactive } from 'vue';
import { useAgreementStore } from '../store';
import AgreementFilter from '../components/AgreementFilter.vue';
import AgreementTable from '../components/AgreementTable.vue';
import AgreementPagination from '../components/AgreementPagination.vue';
import AgreementDetailModal from '../components/AgreementDetailModal.vue';
import AgreementFormModal from '../components/AgreementFormModal.vue';
import AgreementCategoryManager from '../components/AgreementCategoryManager.vue';
import AgreementHeader from '../components/AgreementHeader.vue';
import AgreementBreakdown from '../components/AgreementBreakdown.vue';
import ConfirmDeleteModal from '../../../components/ConfirmDeleteModal.vue';
import type { Agreement } from '../data/agreements';
interface AgreementFormData {
  title: string;
  partner_id: string;
  category_id: string;
  agreement_type: string;
  status: string;
  responsible_user_id: string;
  start_date: string;
  end_date: string;
  reporting_requirement: string;
  description: string;
}

const store = useAgreementStore();

onMounted(() => {
  store.loadAgreements();
});



const categorySummary = computed(() => {
  const counts: Record<string, number> = {};
  for (const a of store.agreements) {
    counts[a.type] = (counts[a.type] || 0) + 1;
  }
  return Object.entries(counts)
    .map(([type, count]) => ({ type, count }))
    .sort((a, b) => b.count - a.count);
});

const emptyMessage = computed(() => {
  const parts: string[] = [];
  if (store.filters.search.trim()) parts.push(`matching "${store.filters.search.trim()}"`);
  if (store.filters.status) parts.push(`status ${store.filters.status}`);
  if (store.filters.type) parts.push(`type ${store.filters.type}`);
  return parts.length ? `No agreements found ${parts.join(' and ')}.` : 'No agreements found.';
});

const clearFilters = () => {
  store.setFilters({ search: '', status: '', type: '' });
};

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

onUnmounted(() => {
  if (toastTimer) clearTimeout(toastTimer);
});

// Detail modal state
const detailModalVisible = ref(false);
const selectedAgreement = ref<Agreement | null>(null);

const openDetailModal = (agreement: Agreement) => {
  selectedAgreement.value = agreement;
  detailModalVisible.value = true;
};

const closeDetailModal = () => {
  detailModalVisible.value = false;
  selectedAgreement.value = null;
};

// Form modal state (add / edit)
const formModalVisible = ref(false);
const editingAgreement = ref<Agreement | null>(null);
const isSaving = ref(false);

const openFormModal = (agreement: Agreement | null = null) => {
  // Open modal immediately with list data
  editingAgreement.value = agreement;
  formModalVisible.value = true;
  // Fetch full data in background to refresh fields if available
  if (agreement) {
    store.fetchAgreementById(agreement.dbId).then((full) => {
      if (full) editingAgreement.value = full;
    });
  }
};

const closeFormModal = () => {
  formModalVisible.value = false;
  editingAgreement.value = null;
  isSaving.value = false;
};



// Category Manager
const categoryManagerVisible = ref(false);

const openCategoryManager = () => {
  categoryManagerVisible.value = true;
};

const closeCategoryManager = () => {
  categoryManagerVisible.value = false;
};

const handleCategoryUpdated = () => {
  store.loadAgreements(true);
};

// Action handlers
const handleView = (agreement: Agreement) => {
  openDetailModal(agreement);
};

const handleEdit = (agreement: Agreement) => {
  openFormModal(agreement);
};

const handleAdd = () => {
  openFormModal(null);
};

// Delete confirmation state
const deleteConfirmVisible = ref(false);
const deletingAgreement = ref<Agreement | null>(null);

const handleDelete = (agreement: Agreement) => {
  deletingAgreement.value = agreement;
  deleteConfirmVisible.value = true;
};

const confirmDelete = async () => {
  if (!deletingAgreement.value) return;
  isSaving.value = true;
  const success = await store.removeAgreement(deletingAgreement.value.dbId);
  isSaving.value = false;
  deleteConfirmVisible.value = false;
  deletingAgreement.value = null;
  if (success) {
    showToast('success', `Agreement has been deleted.`);
  } else {
    showToast('error', 'Failed to delete agreement.');
  }
};

const handleSave = async (data: Record<string, any>) => {
  isSaving.value = true;
  if (editingAgreement.value) {
    // Update existing
    const success = await store.updateAgreement(editingAgreement.value.dbId, data);
    isSaving.value = false;
    if (success) {
      showToast('success', `Agreement has been updated.`);
      closeFormModal();
      // Reload in background to ensure frontend matches database
      store.loadAgreements(true);
    } else {
      showToast('error', 'Failed to update agreement.');
    }
  } else {
    // Create new
    const success = await store.addAgreement(data);
    isSaving.value = false;
    if (success) {
      showToast('success', `Agreement has been created.`);
      closeFormModal();
      // Reload in background to ensure frontend matches database
      store.loadAgreements(true);
    } else {
      showToast('error', 'Failed to create agreement.');
    }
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
</style>