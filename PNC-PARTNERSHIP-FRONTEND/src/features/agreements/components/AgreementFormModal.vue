<template>
  <Teleport to="body">
    <Transition name="modal-fade">
      <div
        v-if="visible"
        class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
        @click="handleBackdropClick"
        @keydown="handleKeydown"
        tabindex="-1"
      >
        <Transition name="modal-scale">
          <div
            v-if="visible"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 sm:mx-0 flex flex-col max-h-[90vh]"
          >
            <div class="shrink-0 bg-blue-600 rounded-t-2xl px-6 py-5">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-lg font-bold text-white">{{ agreement ? 'Edit agreement' : 'Add agreement' }}</h2>
                </div>
                <button @click="$emit('close')" class="p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all focus:outline-none focus:ring-2 focus:ring-white/30" aria-label="Close" title="Close">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5 form-body-scroll">
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Title <span class="text-red-400">*</span></label>
                <input v-model="form.title" type="text" placeholder="e.g. Strategic Technology Partnership"
                  class="w-full border rounded-xl px-4 py-2.5 text-sm bg-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200"
                  :class="errors.title ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'" />
                <p v-if="errors.title" class="text-xs text-red-500 mt-1.5">{{ errors.title }}</p>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Partner <span class="text-red-400">*</span></label>
                  <select v-model="form.partner_id"
                    class="appearance-none w-full border rounded-xl pl-4 pr-10 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 cursor-pointer"
                    :class="errors.partner_id ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'">
                    <option value="" disabled>Select partner</option>
                    <option v-for="p in partnerList" :key="p.id" :value="p.id">{{ p.name }}</option>
                  </select>
                  <p v-if="errors.partner_id" class="text-xs text-red-500 mt-1.5">{{ errors.partner_id }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Category <span class="text-red-400">*</span></label>
                  <select v-model="form.category_id"
                    class="appearance-none w-full border rounded-xl pl-4 pr-10 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 cursor-pointer"
                    :class="errors.category_id ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'">
                    <option value="" disabled>Select category</option>
                    <option v-for="c in categoryList" :key="c.id" :value="c.id">{{ c.name }}</option>
                  </select>
                  <p v-if="errors.category_id" class="text-xs text-red-500 mt-1.5">{{ errors.category_id }}</p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Agreement Type <span class="text-red-400">*</span></label>
                  <select v-model="form.agreement_type"
                    class="appearance-none w-full border rounded-xl pl-4 pr-10 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 cursor-pointer"
                    :class="errors.agreement_type ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'">
                    <option value="" disabled>Select type</option>
                    <option v-for="t in types" :key="t" :value="t">{{ t }}</option>
                  </select>
                  <p v-if="errors.agreement_type" class="text-xs text-red-500 mt-1.5">{{ errors.agreement_type }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Focal Person <span class="text-red-400">*</span></label>
                  <select v-model="form.responsible_user_id"
                    class="appearance-none w-full border rounded-xl pl-4 pr-10 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 cursor-pointer"
                    :class="errors.responsible_user_id ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'">
                    <option value="" disabled>Select user</option>
                    <option v-for="u in userList" :key="u.id" :value="u.id">{{ u.name }}</option>
                  </select>
                  <p v-if="errors.responsible_user_id" class="text-xs text-red-500 mt-1.5">{{ errors.responsible_user_id }}</p>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-400">*</span></label>
                  <select v-model="form.status"
                    class="appearance-none w-full border rounded-xl pl-4 pr-10 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200 cursor-pointer"
                    :class="errors.status ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'">
                    <option value="" disabled>Select status</option>
                    <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                  </select>
                  <p v-if="errors.status" class="text-xs text-red-500 mt-1.5">{{ errors.status }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Start Date <span class="text-red-400">*</span></label>
                  <input v-model="form.start_date" type="date"
                    class="w-full border rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200"
                    :class="errors.start_date ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'" />
                  <p v-if="errors.start_date" class="text-xs text-red-500 mt-1.5">{{ errors.start_date }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">End Date <span class="text-red-400">*</span></label>
                  <input v-model="form.end_date" type="date"
                    class="w-full border rounded-xl px-4 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-400 transition-all duration-200"
                    :class="errors.end_date ? 'border-red-300 bg-red-50' : 'border-slate-200 hover:border-slate-300'" />
                  <p v-if="errors.end_date" class="text-xs text-red-500 mt-1.5">{{ errors.end_date }}</p>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Upload Document</label>
                <div
                  class="relative border-2 border-dashed rounded-xl p-6 transition-all duration-200 cursor-pointer"
                  :class="dragOver ? 'border-blue-400 bg-blue-50/50' : file ? 'border-emerald-300 bg-emerald-50/30' : 'border-slate-300 hover:border-blue-300 hover:bg-slate-50/50'"
                  @dragover.prevent="dragOver = true"
                  @dragleave.prevent="dragOver = false"
                  @drop.prevent="onDrop"
                  @click="fileInput?.click()"
                >
                  <input
                    ref="fileInput"
                    type="file"
                    class="hidden"
                    @change="onFileChange"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.jpg,.jpeg,.png"
                  />

                  <div v-if="file || existingFileName" class="flex items-center gap-4">
                    <div class="w-10 h-12 rounded-lg bg-white shadow-sm border border-emerald-100 flex items-center justify-center shrink-0">
                      <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                      </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                      <p class="text-sm font-medium text-slate-800 truncate">{{ file ? file.name : existingFileName }}</p>
                      <p v-if="file" class="text-xs text-slate-400 mt-0.5">{{ formatFileSize(file.size) }}</p>
                      <p v-else class="text-xs text-slate-400 mt-0.5">Existing document</p>
                    </div>
                    <button
                      type="button"
                      @click.stop="removeFile"
                      class="p-1.5 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors"
                      title="Remove file"
                    >
                      Remove
                    </button>
                  </div>

                  <div v-else class="flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center">
                      <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                      </svg>
                    </div>
                    <div class="text-center">
                      <p class="text-sm font-medium text-slate-600">Drop file here or <span class="text-blue-600">browse</span></p>
                      <p class="text-xs text-slate-400 mt-0.5">PDF, DOC, XLS, TXT, images up to 10MB</p>
                    </div>
                  </div>
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Description</label>
                <RichTextEditor v-model="form.description" />
              </div>
            </div>

            <div class="shrink-0 bg-white rounded-b-2xl border-t border-slate-100 px-6 py-4">
              <div class="flex items-center justify-end gap-3">
                <button @click="$emit('close')" title="Cancel" class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-xl hover:bg-red-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                  Cancel
                </button>
                <button @click="handleSubmit" :disabled="saving" title="Save agreement"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-xl shadow-sm hover:bg-blue-700 hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:opacity-70 disabled:cursor-not-allowed">
                  {{ saving ? 'Saving...' : (agreement ? 'Update' : 'Create') }}
                </button>
              </div>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { reactive, ref, watch } from 'vue';
import apiClient from '../../../services/api';
import { agreementStatuses } from '../data/agreements';
import type { Agreement } from '../data/agreements';
import { toDateInput } from '../../../utils/formHelpers';
import RichTextEditor from '../../../components/ui/RichTextEditor.vue';

const props = defineProps<{
  visible: boolean;
  agreement: Agreement | null;
  saving?: boolean;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'save', data: Record<string, any>): void;
}>();

const types = ref<string[]>([]);
const statuses = agreementStatuses;

async function loadAgreementTypes() {
  try {
    const res = await apiClient.get('/lookups/agreement_type');
    types.value = res?.data?.data ?? [];
  } catch (e) {
    console.error('Failed to load agreement types:', e);
  }
}

const partnerList = ref<{ id: number; name: string }[]>([]);
const categoryList = ref<{ id: number; name: string }[]>([]);
const userList = ref<{ id: number; name: string }[]>([]);

async function loadFormData() {
  try {
    const [partners, categories, users] = await Promise.all([
      apiClient.get('/partners?per_page=100'),
      apiClient.get('/agreement-categories'),
      apiClient.get('/users?per_page=100'),
    ]);
    const extract = (resp: any) => {
      const items = resp?.data?.data ?? resp?.data ?? [];
      return Array.isArray(items) ? items : [];
    };
    partnerList.value = extract(partners).map((p: any) => ({ id: p.id, name: p.partner_name ?? p.name }));
    categoryList.value = extract(categories).map((c: any) => ({ id: c.id, name: c.category_name ?? c.name }));
    userList.value = extract(users).map((u: any) => ({ id: u.id, name: u.name }));
  } catch (e) {
    console.error('Failed to load form data:', e);
  }
}

const fileInput = ref<HTMLInputElement | null>(null);
const file = ref<File | null>(null);
const existingFileName = ref<string | null>(null);
const dragOver = ref(false);

function onDrop(e: DragEvent): void {
  dragOver.value = false;
  const droppedFile = e.dataTransfer?.files?.[0];
  if (droppedFile) validateAndSetFile(droppedFile);
}

function onFileChange(e: Event): void {
  const target = e.target as HTMLInputElement;
  const selected = target.files?.[0];
  if (selected) validateAndSetFile(selected);
}

function validateAndSetFile(f: File): void {
  const maxSize = 10 * 1024 * 1024;
  if (f.size > maxSize) {
    delete errors.file;
    errors.file = 'File exceeds 10MB limit.';
    return;
  }
  delete errors.file;
  file.value = f;
}

function removeFile(): void {
  file.value = null;
  existingFileName.value = null;
  if (fileInput.value) fileInput.value.value = '';
}

function formatFileSize(bytes: number): string {
  if (bytes < 1024) return bytes + ' B';
  if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
  return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

const form = reactive({
  title: '',
  partner_id: '',
  category_id: '',
  agreement_type: '',
  status: '',
  responsible_user_id: '',
  start_date: '',
  end_date: '',
  reporting_requirement: '',
  description: '',
});

const errors = reactive<Record<string, string>>({});

function populateFormFromAgreement(agreement: Agreement) {
  form.title = agreement.title;
  form.partner_id = String(agreement.partner_id ?? '');
  form.category_id = String(agreement.category_id ?? '');
  form.agreement_type = agreement.rawType || agreement.type;
  form.status = agreement.status;
  form.responsible_user_id = String(agreement.responsible_user_id ?? '');
  form.start_date = toDateInput(agreement.startDate);
  form.end_date = toDateInput(agreement.endDate);
  form.reporting_requirement = agreement.reportingRequirements;
  form.description = agreement.description;
}

function resetForm() {
  form.title = '';
  form.partner_id = '';
  form.category_id = '';
  form.agreement_type = '';
  form.status = '';
  form.responsible_user_id = '';
  form.start_date = '';
  form.end_date = '';
  form.reporting_requirement = '';
  form.description = '';
}  watch(() => props.visible, (val) => {
    if (val) {
      loadFormData();
      loadAgreementTypes();
      file.value = null;
      if (fileInput.value) fileInput.value.value = '';
      if (props.agreement) {
        populateFormFromAgreement(props.agreement);
        existingFileName.value = props.agreement.fileName || null;
      } else {
        resetForm();
        existingFileName.value = null;
      }
      Object.keys(errors).forEach((k) => delete errors[k]);
    }
  });

watch(() => props.agreement, (agreement) => {
  // Re-populate form when background fetch returns full data
  if (agreement && props.visible) {
    populateFormFromAgreement(agreement);
    if (agreement.fileName) existingFileName.value = agreement.fileName;
  }
});

// Clear individual field errors as the user fills them in
watch(form, () => {
  if (form.title.trim()) delete errors.title;
  if (form.partner_id) delete errors.partner_id;
  if (form.category_id) delete errors.category_id;
  if (form.agreement_type) delete errors.agreement_type;
  if (form.status) delete errors.status;
  if (form.responsible_user_id) delete errors.responsible_user_id;
  if (form.start_date) delete errors.start_date;
  if (form.end_date) delete errors.end_date;
}, { deep: true });

function validate(): boolean {
  Object.keys(errors).forEach((k) => delete errors[k]);
  let valid = true;
  if (!form.title.trim()) { errors.title = 'Title is required'; valid = false; }
  if (!form.partner_id) { errors.partner_id = 'Partner is required'; valid = false; }
  if (!form.category_id) { errors.category_id = 'Category is required'; valid = false; }
  if (!form.agreement_type) { errors.agreement_type = 'Agreement type is required'; valid = false; }
  if (!form.responsible_user_id) { errors.responsible_user_id = 'Responsible user is required'; valid = false; }
  if (!form.status) { errors.status = 'Status is required'; valid = false; }
  if (!form.start_date) { errors.start_date = 'Start date is required'; valid = false; }
  if (!form.end_date) { errors.end_date = 'End date is required'; valid = false; }
  return valid;
}

function handleSubmit() {
  if (!validate()) return;
  emit('save', {
    ...form,
    file: file.value,
    file_name: file.value?.name || null,
  });
}

function handleBackdropClick(e: MouseEvent) {
  if ((e.target as HTMLElement).classList.contains('modal-backdrop')) emit('close');
}

function handleKeydown(e: KeyboardEvent) {
  if (e.key === 'Escape') emit('close');
}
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
