<script setup lang="ts">
import { computed, onMounted, onUnmounted, ref, reactive } from "vue";
import type { ContactData } from "../../../services/types";
import { useContactStore } from "../store";
import ContactTable from "../components/ContactTable.vue";
import ContactFilter from "../components/ContactFilter.vue";
import ContactPagination from "../components/ContactPagination.vue";
import ContactFormModal from "../components/ContactFormModal.vue";
import ContactDetailModal from "../components/ContactDetailModal.vue";
import ConfirmDeleteModal from "../../../components/ConfirmDeleteModal.vue";

const store = useContactStore();

onMounted(() => {
  store.loadContacts();
});

function formatNumber(n: number): string {
  if (n >= 1_000_000) return (n / 1_000_000).toFixed(1).replace(/\.0$/, "") + "M";
  if (n >= 1_000) return (n / 1_000).toFixed(1).replace(/\.0$/, "") + "K";
  return n.toLocaleString();
}

const primaryCount = computed(
  () => store.contacts.filter((c) => c.is_primary).length,
);

const secondaryCount = computed(
  () => store.contacts.filter((c) => !c.is_primary).length,
);

const activeCount = computed(
  () => store.contacts.filter((c) => c.status === "active").length,
);

const kpis = computed(() => {
  const total = store.contacts.length
  return [
    {
      title: 'Total contacts',
      value: total,
      icon: 'contacts',
      iconBgClass: 'bg-gradient-to-br from-blue-50 to-blue-100 group-hover:from-blue-100 group-hover:to-blue-200',
      iconColorClass: 'text-blue-700',
      labelColorClass: 'text-blue-700',
      valueColorClass: 'text-blue-700',
      cardHoverClass: 'hover:border-blue-200/70',
    },
    {
      title: 'Active contacts',
      value: activeCount.value,
      icon: 'active',
      iconBgClass: 'bg-gradient-to-br from-emerald-50 to-emerald-100 group-hover:from-emerald-100 group-hover:to-emerald-200',
      iconColorClass: 'text-emerald-700',
      labelColorClass: 'text-emerald-700',
      valueColorClass: 'text-emerald-700',
      cardHoverClass: 'hover:border-emerald-200/70',
    },
    {
      title: 'Primary',
      value: primaryCount.value,
      icon: 'primary',
      iconBgClass: 'bg-gradient-to-br from-purple-50 to-purple-100 group-hover:from-purple-100 group-hover:to-purple-200',
      iconColorClass: 'text-purple-700',
      labelColorClass: 'text-purple-700',
      valueColorClass: 'text-purple-700',
      cardHoverClass: 'hover:border-purple-200/70',
    },
    {
      title: 'Secondary',
      value: secondaryCount.value,
      icon: 'secondary',
      iconBgClass: 'bg-gradient-to-br from-slate-50 to-slate-100 group-hover:from-slate-100 group-hover:to-slate-200',
      iconColorClass: 'text-slate-700',
      labelColorClass: 'text-slate-700',
      valueColorClass: 'text-slate-700',
      cardHoverClass: 'hover:border-slate-200/70',
    },
  ]
})

// --- Detail modal state ---
const showDetailModal = ref(false);
const viewingContact = ref<ContactData | null>(null);

function handleView(contact: ContactData) {
  viewingContact.value = contact;
  showDetailModal.value = true;
}

function closeDetailModal() {
  showDetailModal.value = false;
  viewingContact.value = null;
}

// --- Form modal state ---
const showFormModal = ref(false);
const editingContact = ref<ContactData | null>(null);
const formSaving = ref(false);

// Delete confirmation state
const deleteConfirmVisible = ref(false);
const deletingContact = ref<ContactData | null>(null);

// ── Toast notification ───────────────────────────────────────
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

function handleAdd() {
  editingContact.value = null;
  showFormModal.value = true;
}

function handleEdit(contact: ContactData) {
  // Open modal immediately with list data
  editingContact.value = contact;
  showFormModal.value = true;
  // Fetch full data in background to refresh fields if available
  store.fetchContactById(contact.id).then((full) => {
    if (full) editingContact.value = full;
  });
}

function handleDelete(id: number) {
  const contact = store.contacts.find((c) => c.id === id);
  if (!contact) return;
  deletingContact.value = contact;
  deleteConfirmVisible.value = true;
}

async function confirmDelete() {
  if (!deletingContact.value) return;
  const success = await store.removeContact(deletingContact.value.id);
  deleteConfirmVisible.value = false;
  deletingContact.value = null;
  if (success) {
    showToast('success', `Contact has been deleted.`);
  } else {
    showToast('error', 'Failed to delete contact.');
  }
}

async function handleFormSave(data: {
  partner_id: number;
  contacts: Array<{
    full_name: string;
    position: string;
    email: string;
    phone: string[];
    is_primary: boolean;
    is_active: boolean;
  }>;
}) {
  formSaving.value = true;
  let success = true;

  if (editingContact.value) {
    // Editing mode: update the existing contact (first person)
    const person = data.contacts[0];
    success = await store.updateContact(editingContact.value.id, {
      partner_id: data.partner_id,
      full_name: person.full_name,
      position: person.position,
      email: person.email,
      phone: person.phone,
      is_primary: person.is_primary,
      status: person.is_active ? 'active' : 'deactive',
    });

    // If there are additional persons, create them as new contacts
    if (success && data.contacts.length > 1) {
      const newPersons = data.contacts.slice(1);
      success = await store.addMultipleContacts({
        partner_id: data.partner_id,
        contacts: newPersons,
      });
    }
  } else {
    // Creating new contacts
    success = await store.addMultipleContacts(data);
  }

  formSaving.value = false;
  if (success) {
    if (editingContact.value) {
      showToast('success', `Contact has been updated.`);
    } else {
      showToast('success', `Contact has been created.`);
    }
    showFormModal.value = false;
    editingContact.value = null;
  } else {
    showToast('error', `Failed to ${editingContact.value ? 'update' : 'create'} contact.`);
  }
}

function closeFormModal() {
  showFormModal.value = false;
  editingContact.value = null;
}
</script>

<template>
  <div class="space-y-6 animate-fade-in">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
      <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Contact management</h1>
    </div>

    <!-- Stats summary -->
    <div v-if="!store.loading && store.contacts.length" class="grid grid-cols-2 sm:grid-cols-4 gap-4 animate-slide-in">
      <div
        v-for="(kpi, idx) in kpis"
        :key="idx"
        class="group bg-white rounded-xl border border-gray-200 p-7 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
        :class="kpi.cardHoverClass"
      >
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs font-semibold " :class="kpi.labelColorClass">{{ kpi.title }}</p>
            <p class="text-2xl sm:text-3xl font-bold tracking-tight mt-1" :class="kpi.valueColorClass">{{ kpi.value }}</p>
          </div>
          <div
            class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300"
            :class="kpi.iconBgClass"
          >
            <svg v-if="kpi.icon === 'contacts'" class="w-5.5 h-5.5" :class="kpi.iconColorClass" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
            <svg v-else-if="kpi.icon === 'active'" class="w-5.5 h-5.5" :class="kpi.iconColorClass" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <svg v-else-if="kpi.icon === 'primary'" class="w-5.5 h-5.5" :class="kpi.iconColorClass" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
            <svg v-else-if="kpi.icon === 'secondary'" class="w-5.5 h-5.5" :class="kpi.iconColorClass" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Filters -->
    <ContactFilter @add="handleAdd" />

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
      <p class="text-gray-500 font-medium">Loading contacts...</p>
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
          @click="store.loadContacts()"
          class="text-sm font-medium text-red-700 hover:text-red-800 bg-red-100 hover:bg-red-200 px-3 py-1.5 rounded-lg transition-colors"
        >
          Retry
        </button>
      </div>
    </div>

    <!-- Empty state -->
    <div
      v-else-if="store.filteredContacts.length === 0 && !store.loading"
      class="bg-white rounded-xl shadow-sm border border-gray-200 p-16 flex flex-col items-center justify-center text-center animate-fade-in"
    >
      <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-5">
        <svg
          class="w-8 h-8 text-gray-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.5"
            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"
          />
        </svg>
      </div>
      <p class="text-gray-900 font-semibold text-lg">No contacts found</p>
      <p class="text-gray-500 text-sm mt-1 max-w-sm">
      </p>
      <button
        v-if="store.filters.search || store.filters.position || store.filters.primary || store.filters.active"
        @click="store.setFilters({ search: '', position: '', primary: '', active: '' })"
        class="mt-5 text-sm font-medium text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg transition-colors"
      >
        Back to all contact
      </button>
    </div>

    <!-- Contact table -->
    <template v-else>
      <div class="animate-fade-in">
        <ContactTable
          :contacts="store.paginatedContacts"
          @view="handleView"
          @edit="handleEdit"
          @delete="handleDelete"
        />
      </div>

      <!-- Pagination (hide when 10 or fewer contacts fit on one page) -->
      <ContactPagination
        v-if="store.totalFiltered > 10"
        :current-page="store.pagination.currentPage"
        :last-page="store.lastPage"
        :total="store.totalFiltered"
        :per-page="store.pagination.perPage"
        @page-change="store.setPage"
        @per-page-change="store.setPerPage"
      />
    </template>

    <!-- Detail Modal -->
    <ContactDetailModal
      :visible="showDetailModal"
      :contact="viewingContact"
      @close="closeDetailModal"
    />

    <!-- Form Modal (Add / Edit) -->
    <ContactFormModal
      :visible="showFormModal"
      :contact="editingContact"
      :saving="formSaving"
      @close="closeFormModal"
      @save="handleFormSave"
    />

    <!-- Delete Confirmation Modal -->
    <ConfirmDeleteModal
      :visible="deleteConfirmVisible"
      item-type="Contact"
      :item-name="deletingContact?.full_name || ''"
      @close="deleteConfirmVisible = false; deletingContact = null"
      @confirm="confirmDelete"
    />

    <!-- Success/Error Toast -->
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

<style scoped>
.toast-slide-enter-active { transition: all 0.3s ease-out; }
.toast-slide-leave-active { transition: all 0.2s ease-in; }
.toast-slide-enter-from { opacity: 0; transform: translateX(100px); }
.toast-slide-leave-to { opacity: 0; transform: translateX(100px); }
</style>