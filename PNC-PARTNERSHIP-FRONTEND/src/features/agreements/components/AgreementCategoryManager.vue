<template>
  <Teleport to="body">
    <Transition name="modal-fade">
      <div
        v-if="visible"
        class="modal-backdrop fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4 pt-16 sm:pt-4"
        @click="handleBackdropClick"
        @keydown="handleKeydown"
        tabindex="-1"
      >
        <Transition name="modal-scale">
          <div
            v-if="visible"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl flex flex-col max-h-[90vh]"
          >
            <!-- HEADER -->
            <div class="shrink-0 bg-blue-600 rounded-t-2xl px-6 py-5">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-lg font-bold text-white">Manage categories</h2>
                </div>
                <button
                  @click="$emit('close')"
                  class="p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all focus:outline-none focus:ring-2 focus:ring-white/30"
                  aria-label="Close"
                >
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- BODY -->
            <div v-if="loading" class="flex-1 overflow-y-auto flex flex-col items-center justify-center py-20 form-body-scroll">
              <svg class="animate-spin h-8 w-8 text-blue-500 mb-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
              </svg>
              <p class="text-slate-500 font-medium">Loading categories...</p>
            </div>

            <!-- ERROR -->
            <div
              v-else-if="error"
              class="flex-1 overflow-y-auto mx-6 mt-5 bg-red-50 border border-red-200 rounded-xl p-4 text-red-700 form-body-scroll"
            >
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                  <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <p class="text-sm font-medium">{{ error }}</p>
              </div>
            </div>

            <!-- CONTENT -->
            <div v-else class="flex-1 overflow-y-auto px-6 py-5 space-y-5 form-body-scroll">
              <!-- Add category form -->
              <div class="bg-slate-50/80 rounded-xl p-4 border border-slate-200/60">
                <div class="flex items-center justify-between mb-3">
                  <h3 class="text-sm font-semibold text-slate-700">
                    {{ editingCategory ? 'Edit category' : 'Add new category' }}
                  </h3>
                  <button
                    v-if="editingCategory"
                    @click="cancelEdit"
                    class="text-xs text-slate-500 hover:text-slate-700 hover:underline"
                  >
                    Cancel
                  </button>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                  <div class="flex-1">
                    <input
                      v-model="form.name"
                      type="text"
                      placeholder="Category name..."
                      class="w-full border rounded-xl px-4 py-2.5 text-sm bg-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200"
                      :class="formError ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'"
                      @keydown.enter="handleAddOrUpdate"
                    />
                    <p v-if="formError" class="text-xs text-red-500 mt-1.5">{{ formError }}</p>
                  </div>
                  <div class="relative">
                    <select
                      v-model="form.color"
                      class="appearance-none border rounded-xl pl-9 pr-10 py-2.5 w-full sm:w-40 bg-white text-sm cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 hover:border-slate-300"
                      :class="formError ? 'border-red-300 bg-red-50' : 'border-slate-200 text-slate-700'"
                    >
                      <option value="">No color</option>
                      <option v-for="c in colorOptions" :key="c.value" :value="c.value">{{ c.label }}</option>
                    </select>
                    <div
                      v-if="form.color"
                      class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full"
                      :style="{ backgroundColor: form.color }"
                    />
                    <svg
                      class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
                      fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>                    <button
                      v-if="canManageCategories"
                      @click="handleAddOrUpdate"
                      :disabled="saving"
                      class="inline-flex items-center justify-center rounded-xl px-5 py-2.5 bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 shadow-sm hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:opacity-70 disabled:cursor-not-allowed active:scale-[0.97] shrink-0"
                    >
                    {{ saving ? 'Saving...' : (editingCategory ? 'Update' : 'Add') }}
                  </button>
                </div>
              </div>

              <!-- Categories list -->
              <div v-if="categories.length === 0" class="flex flex-col items-center justify-center py-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
                  <svg class="w-7 h-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                  </svg>
                </div>
                <p class="text-slate-900 font-semibold text-sm">No categories yet</p>
                <p class="text-slate-400 text-xs mt-1">Create your first category above to organize agreements.</p>
              </div>

              <div v-else class="space-y-2">
                <div
                  v-for="(category, index) in categories"
                  :key="category.id"
                  class="group flex items-center justify-between px-4 py-3 rounded-xl border transition-all duration-200 hover:border-slate-300 hover:shadow-sm"
                  :class="index % 2 === 0 ? 'bg-white border-slate-200/70' : 'bg-slate-50/60 border-slate-200/50'"
                >
                  <div class="flex items-center gap-3 min-w-0 flex-1">
                    <div
                      class="w-9 h-9 rounded-lg flex items-center justify-center text-base shrink-0 shadow-sm"
                      :style="getColorStyle(category)"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-semibold text-slate-800 truncate">{{ category.name }}</p>
                      <p v-if="category.description" class="text-xs text-slate-400 truncate mt-0.5">{{ category.description }}</p>
                    </div>
                    <span
                      class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 shrink-0"
                    >
                      {{ category.agreement_count ?? 0 }} agreements
                    </span>
                  </div>
                  <div class="flex items-center gap-1 pl-3 shrink-0">
                    <button
                      v-if="canManageCategories"
                      @click="startEdit(category)"
                      class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all opacity-0 group-hover:opacity-100 focus:opacity-100"
                      title="Edit category"
                      aria-label="Edit category"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                      </svg>
                    </button>
                    <button
                      v-if="canManageCategories"
                      @click="confirmDeleteCategory(category)"
                      class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all opacity-0 group-hover:opacity-100 focus:opacity-100"
                      title="Delete category"
                      aria-label="Delete category"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Footer -->
            <div class="shrink-0 bg-white rounded-b-2xl border-t border-slate-100 px-6 py-4">
              <div class="flex items-center justify-end">
                <button
                  @click="$emit('close')" title="Close"
                  class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-xl hover:bg-red-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/20"
                >
                  Close
                </button>
              </div>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>

    <!-- Delete confirmation dialog -->
    <Transition name="modal-fade">
      <div
        v-if="deleteConfirm.visible"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
        @click="cancelDelete"
      >
        <Transition name="modal-scale">
          <div
            v-if="deleteConfirm.visible"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden"
            @click.stop
          >
            <div class="px-6 pt-6 pb-4 text-center">
              <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
              </div>
              <h3 class="text-lg font-bold text-slate-900">Delete Category</h3>
              <p class="text-sm text-slate-500 mt-2">
                Are you sure you want to delete
                <span class="font-semibold text-slate-700">"{{ deleteConfirm.category?.name }}"</span>?
              </p>
              <p v-if="(deleteConfirm.category?.agreement_count ?? 0) > 0" class="text-xs text-amber-600 mt-2 bg-amber-50 rounded-lg px-3 py-2">
                This category has {{ deleteConfirm.category?.agreement_count }} agreement(s). Deleting it may affect those agreements.
              </p>
            </div>
            <div class="flex items-center justify-end gap-3 px-6 pb-6 pt-4 border-t border-slate-100">
              <button
                @click="cancelDelete" title="Cancel"
                class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-xl hover:bg-red-700 transition-all duration-200"
              >
                Cancel
              </button>
              <button
                @click="executeDelete"
                :disabled="saving" title="Delete category"
                class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-xl hover:bg-red-700 shadow-sm shadow-red-200 transition-all duration-200 disabled:opacity-70 disabled:cursor-not-allowed"
              >
                {{ saving ? 'Deleting...' : 'Delete' }}
              </button>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { reactive, ref, watch } from "vue";
import { usePermissionStore } from "../../../stores/permission";
import { agreementCategoryApi } from "../api/agreement-category.api";
import type { AgreementCategory } from "../data/agreements";

const permissionStore = usePermissionStore();
const canManageCategories = permissionStore.hasPermission('category.manage');

const props = defineProps<{
  visible: boolean;
}>();

const emit = defineEmits<{
  (e: "close"): void;
  (e: "updated"): void;
}>();

const categories = ref<AgreementCategory[]>([]);
const loading = ref(false);
const saving = ref(false);
const error = ref<string | null>(null);
const formError = ref<string | null>(null);
const editingCategory = ref<AgreementCategory | null>(null);

const form = reactive({
  name: "",
  color: "",
});

const colorOptions = [
  { value: "#3b82f6", label: "Blue" },
  { value: "#10b981", label: "Green" },
  { value: "#f59e0b", label: "Amber" },
  { value: "#ef4444", label: "Red" },
  { value: "#8b5cf6", label: "Purple" },
  { value: "#ec4899", label: "Pink" },
  { value: "#06b6d4", label: "Cyan" },
  { value: "#f97316", label: "Orange" },
  { value: "#6366f1", label: "Indigo" },
  { value: "#14b8a6", label: "Teal" },
];

const deleteConfirm = reactive<{
  visible: boolean;
  category: AgreementCategory | null;
}>({
  visible: false,
  category: null,
});

function getColorStyle(category: AgreementCategory) {
  const color = category.color || "#3b82f6";
  return {
    backgroundColor: color + "15",
    color: color,
    border: `1px solid ${color}30`,
  };
}

async function loadCategories() {
  loading.value = true;
  error.value = null;
  try {
    categories.value = await agreementCategoryApi.getAll();
  } catch {
    error.value = "Failed to load categories.";
  } finally {
    loading.value = false;
  }
}

function resetForm() {
  form.name = "";
  form.color = "";
  formError.value = null;
  editingCategory.value = null;
}

function startEdit(category: AgreementCategory) {
  editingCategory.value = category;
  form.name = category.name;
  form.color = category.color || "";
  formError.value = null;
}

function cancelEdit() {
  resetForm();
}

async function handleAddOrUpdate() {
  const name = form.name.trim();
  if (!name) {
    formError.value = "Category name is required.";
    return;
  }
  formError.value = null;
  saving.value = true;

  try {
    if (editingCategory.value) {
      await agreementCategoryApi.update(editingCategory.value.id, {
        name,
        color: form.color || undefined,
      });
    } else {
      await agreementCategoryApi.create({
        name,
        color: form.color || undefined,
      });
    }
    resetForm();
    await loadCategories();
    emit("updated");
  } catch {
    formError.value = editingCategory.value
      ? "Failed to update category."
      : "Failed to create category.";
  } finally {
    saving.value = false;
  }
}

function confirmDeleteCategory(category: AgreementCategory) {
  deleteConfirm.category = category;
  deleteConfirm.visible = true;
}

function cancelDelete() {
  deleteConfirm.visible = false;
  deleteConfirm.category = null;
}

async function executeDelete() {
  if (!deleteConfirm.category) return;
  saving.value = true;
  try {
    await agreementCategoryApi.remove(deleteConfirm.category.id);
    cancelDelete();
    await loadCategories();
    emit("updated");
  } catch {
    error.value = "Failed to delete category.";
  } finally {
    saving.value = false;
  }
}

function handleBackdropClick(e: MouseEvent) {
  if ((e.target as HTMLElement).classList.contains("modal-backdrop")) {
    emit("close");
  }
}

function handleKeydown(e: KeyboardEvent) {
  if (e.key === "Escape") emit("close");
}

watch(
  () => props.visible,
  (val) => {
    if (val) {
      resetForm();
      loadCategories();
    }
  }
);
</script>

<style scoped>
.modal-fade-enter-active { transition: opacity 0.2s ease; }
.modal-fade-leave-active { transition: opacity 0.15s ease; }
.modal-fade-enter-from, .modal-fade-leave-to { opacity: 0; }
.modal-scale-enter-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.modal-scale-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.modal-scale-enter-from { opacity: 0; transform: scale(0.95) translateY(8px); }
.modal-scale-leave-to { opacity: 0; transform: scale(0.95) translateY(8px); }
</style>
