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
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 sm:mx-0 flex flex-col max-h-[90vh]"
          >
            <!-- HEADER -->
            <div class="shrink-0 bg-blue-600 rounded-t-2xl px-6 py-5">
              <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-white">{{ partner ? 'Edit partner' : 'Add partner' }}</h2>
                <button @click="$emit('close')"
                  class="p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all focus:outline-none focus:ring-2 focus:ring-white/30" aria-label="Close" title="Close">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- FORM BODY -->
            <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5 form-body-scroll">
              <!-- Logo upload - centered circular drop zone -->
              <div class="flex flex-col items-center">
                <label class="block text-sm font-medium text-slate-700 mb-3">Partner Logo</label>
                <div
                  class="relative w-28 h-28 rounded-full flex items-center justify-center border-2 border-dashed cursor-pointer transition-all duration-200 overflow-hidden"
                  :class="avatarPreview
                    ? 'border-blue-400 bg-blue-50/40'
                    : isDragOver
                      ? 'border-blue-500 bg-blue-50/60 scale-105'
                      : 'border-slate-300 hover:border-blue-400 hover:bg-slate-50 hover:scale-105'
                  "
                  @click="avatarInputRef?.click()"
                  @dragover.prevent="isDragOver = true"
                  @dragleave.prevent="isDragOver = false"
                  @drop.prevent="handleDrop"
                >
                  <template v-if="avatarPreview">
                    <img :src="avatarPreview" class="w-full h-full object-cover" />
                    <div class="absolute inset-0 bg-black/0 hover:bg-black/30 transition-colors duration-200 flex items-center justify-center group">
                      <button type="button" @click.stop="removeAvatar"
                        class="opacity-0 group-hover:opacity-100 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-all duration-200"
                      >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>
                  </template>
                  <template v-else>
                    <div class="flex flex-col items-center gap-1.5 text-center px-2">
                      <svg class="w-7 h-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Zm16.5-7.5v3.75a.75.75 0 0 1-.75.75H4.5a.75.75 0 0 1-.75-.75V5.25a.75.75 0 0 1 .75-.75h15a.75.75 0 0 1 .75.75v8.25Z" />
                      </svg>
                      <span class="text-[11px] text-slate-400 leading-tight">Upload<br/>logo</span>
                    </div>
                  </template>
                  <input ref="avatarInputRef" type="file" accept="image/jpeg,image/jpg,image/png,image/webp" class="hidden" @change="handleFileChange" />
                </div>
                <p v-if="errors.logo" class="text-xs text-red-500 mt-2">{{ errors.logo }}</p>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Partner Name -->
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Partner Name <span class="text-red-400">*</span></label>
                  <input v-model="form.partner_name" type="text" placeholder="e.g. Global Tech Solutions"
                    @blur="markTouched('partner_name')"
                    :class="fieldClass('partner_name')" />
                  <p v-if="errors.partner_name && touched.partner_name" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.partner_name }}
                  </p>
                </div>

                <!-- Organization Type -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Organization Type <span class="text-red-400">*</span></label>
                  <div class="relative">
                    <select v-model="form.organization_type"
                      @blur="markTouched('organization_type')"
                      :class="fieldClass('organization_type')">
                      <option value="" disabled>Select type</option>
                      <option v-for="opt in organizationTypeOptions" :key="opt" :value="opt">{{ opt }}</option>
                      <option value="Private Sector">Private Sector</option>
                      <option value="NGO/INGO">NGO/INGO</option>
                      <option value="Government">Government</option>
                      <option value="Development Partner">Development Partner</option>
                      <option value="Educational Institution">Educational Institution</option>
                      <option value="Foundation">Foundation</option>
                      <option value="Social Enterprise">Social Enterprise</option>
                      <option value="Media">Media</option>
                      <option value="Professional Association/Network">Professional Association/Network</option>
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>
                  <p v-if="errors.organization_type && touched.organization_type" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.organization_type }}
                  </p>
                </div>

                <!-- Partnership Type -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Partnership Type <span class="text-red-400">*</span></label>
                  <div class="relative">
                    <select v-model="form.partnership_type"
                      @blur="markTouched('partnership_type')"
                      :class="fieldClass('partnership_type')">
                      <option value="" disabled>Select type</option>
                      <option v-for="opt in partnershipTypeOptions" :key="opt" :value="opt">{{ opt }}</option>
                      <option value="Strategic Partner">Strategic Partner</option>
                      <option value="Industry Partner">Industry Partner</option>
                      <option value="Funding Partner">Funding Partner</option>
                      <option value="Training Partner">Training Partner</option>
                      <option value="Recruitment Partner">Recruitment Partner</option>
                      <option value="Technology Partner">Technology Partner</option>
                      <option value="Academic Partner">Academic Partner</option>
                      <option value="Service Partner">Service Partner</option>
                      <option value="Alumni Partner">Alumni Partner</option>
                      <option value="Volunteer Partner">Volunteer Partner</option>
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>
                  <p v-if="errors.partnership_type && touched.partnership_type" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.partnership_type }}
                  </p>
                </div>

                <!-- Industry (Custom Dropdown - Always Pops Downward) -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Industry <span class="text-red-400">*</span></label>
                  <div class="relative" ref="industryRef">
                    <button
                      type="button"
                      class="w-full flex items-center justify-between"
                      :class="fieldClass('industry')"
                      @click="industryOpen = !industryOpen"
                      @blur="onIndustryBlur"
                      :aria-expanded="industryOpen"
                      aria-haspopup="listbox"
                    >
                      <span :class="form.industry ? 'text-slate-900' : 'text-slate-400'">
                        {{ form.industry || 'Select industry' }}
                      </span>
                      <svg
                        class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0 ml-2"
                        :class="industryOpen ? 'rotate-180' : ''"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                      >
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                      </svg>
                    </button>

                    <Transition name="dropdown-slide">
                      <ul
                        v-if="industryOpen"
                        class="absolute left-0 right-0 top-full mt-1 z-30 max-h-48 overflow-y-auto bg-white rounded-xl border border-slate-200 shadow-lg shadow-slate-900/10 py-1"
                        role="listbox"
                        @mousedown.prevent
                      >
                        <li
                          v-for="opt in industryOptions"
                          :key="opt"
                          role="option"
                          :aria-selected="form.industry === opt"
                          class="px-4 py-2.5 text-sm cursor-pointer flex items-center gap-2 transition-colors duration-100"
                          :class="form.industry === opt ? 'bg-blue-50 text-blue-700 font-medium' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900'"
                          @mousedown="selectIndustry(opt)"
                        >
                          <svg
                            v-if="form.industry === opt"
                            class="w-4 h-4 shrink-0 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"
                          >
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                          </svg>
                          <span v-else class="w-4 shrink-0" />
                          {{ opt }}
                        </li>
                      </ul>
                    </Transition>
                  </div>
                  <p v-if="errors.industry && touched.industry" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.industry }}
                  </p>
                </div>

                <!-- Status -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                  <!-- Read-only badge when status is expiring or expired -->
                  <div v-if="form.status === 'expiring' || form.status === 'expired'"
                    class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium"
                    :class="form.status === 'expiring' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20' : 'bg-red-50 text-red-700 ring-1 ring-red-600/20'">
                    <span class="w-2 h-2 rounded-full" :class="form.status === 'expiring' ? 'bg-amber-500' : 'bg-red-500'"></span>
                    {{ form.status === 'expiring' ? 'Expiring' : 'Expired' }}
                  </div>
                  <!-- Editable dropdown for active/inactive -->
                  <div v-else class="relative">
                    <select v-model="form.status" :class="fieldClass('status')">
                      <option value="active">Active</option>
                      <option value="inactive">Inactive</option>
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                  </div>
                </div>

                <!-- Email -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-red-400">*</span></label>
                  <input v-model="form.email" type="email" placeholder="partner@example.com"
                    @blur="markTouched('email')"
                    :class="fieldClass('email')" />
                  <p v-if="errors.email && touched.email" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.email }}
                  </p>
                </div>

                <!-- Phone -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Phone <span class="text-red-400">*</span></label>
                  <input v-model="form.phone" type="text" placeholder="+1 (555) 123-4567"
                    @blur="markTouched('phone')"
                    :class="fieldClass('phone')" />
                  <p v-if="errors.phone && touched.phone" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.phone }}
                  </p>
                </div>

                <!-- Website -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Website</label>
                  <input v-model="form.website" type="url" placeholder="https://example.com"
                    @blur="markTouched('website')"
                    :class="fieldClass('website')" />
                  <p v-if="errors.website && touched.website" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.website }}
                  </p>
                </div>

                <!-- Start Date -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Start Date <span class="text-red-400">*</span></label>
                  <input v-model="form.start_date" type="date"
                    @blur="markTouched('start_date')"
                    :class="fieldClass('start_date')" />
                  <p v-if="errors.start_date && touched.start_date" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.start_date }}
                  </p>
                </div>

                <!-- End Date -->
                <div>
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">End Date <span class="text-red-400">*</span></label>
                  <input v-model="form.end_date" type="date"
                    @blur="markTouched('end_date')"
                    :class="fieldClass('end_date')" />
                  <p v-if="errors.end_date && touched.end_date" class="text-xs text-red-500 mt-1.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.end_date }}
                  </p>
                </div>

                <!-- Address -->
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Address</label>
                  <textarea v-model="form.address" rows="2" placeholder="123 Main Street, City, Country"
                    :class="fieldClass('address')" />
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                  <label class="block text-sm font-medium text-slate-700 mb-1.5">Description</label>
                  <RichTextEditor v-model="form.description" />
                </div>
              </div>
            </div>

            <!-- FOOTER -->
            <div class="shrink-0 bg-white rounded-b-2xl border-t border-slate-100 px-6 py-4">
              <div class="flex items-center justify-end gap-3">
                <button @click="$emit('close')" title="Cancel"
                  class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-xl hover:bg-red-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/20">
                  Cancel
                </button>
                <button @click="handleSubmit" :disabled="saving" title="Save partner"
                  class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-xl shadow-sm hover:bg-blue-700 hover:shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500/40 disabled:opacity-70 disabled:cursor-not-allowed">
                  {{ saving ? 'Saving...' : (partner ? 'Update' : 'Create') }}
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
import { reactive, watch, ref, onMounted, onUnmounted } from 'vue';
import type { Partner } from '../data/partners';
import { toDateInput } from '../../../utils/formHelpers';
import apiClient from '../../../services/api';
import RichTextEditor from '../../../components/ui/RichTextEditor.vue';

const props = defineProps<{
  visible: boolean;
  saving: boolean;
  partner: Partner | null;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
  (e: 'save', data: Record<string, string | File | null>): void;
}>();

const organizationTypeOptions = ref<string[]>([]);
const partnershipTypeOptions = ref<string[]>([]);
const hardcodedIndustryOptions = [
  'IT & Technology', 'Banking & Finance', 'Insurance', 'Telecommunications',
  'Education & TVET', 'E-commerce', 'Consulting', 'Hospitality & Tourism',
  'F&B', 'Manufacturing', 'Logistics & Supply Chain', 'Media & Communications',
  'Health & Healthcare', 'Energy', 'Legal Services', 'Retail', 'Digital Services',
  'Government & Public Sector', 'Development & Humanitarian', 'Agriculture',
  'Aviation', 'Real Estate', 'Professional Services',
];

const industryOptions = ref([...hardcodedIndustryOptions]);

const industryOpen = ref(false);
const industryRef = ref<HTMLElement | null>(null);

async function loadLookupOptions() {
  try {
    const res = await apiClient.get('/lookups');
    const data = res?.data?.data ?? {};
    organizationTypeOptions.value = data.organization_type?.map((l: any) => l.label ?? l) ?? [];
    partnershipTypeOptions.value = data.partnership_type?.map((l: any) => l.label ?? l) ?? [];
    // Keep hardcoded industry options if API doesn't return them
    if (data.industry && Array.isArray(data.industry) && data.industry.length > 0) {
      industryOptions.value = data.industry.map((l: any) => l.label ?? l);
    }
    // Re-apply current form values so they always appear in dropdowns
    organizationTypeOptions.value = ensureValueInOptions(organizationTypeOptions.value, form.organization_type);
    partnershipTypeOptions.value = ensureValueInOptions(partnershipTypeOptions.value, form.partnership_type);
    industryOptions.value = ensureValueInOptions(industryOptions.value, form.industry);
  } catch (e) {
    console.error('Failed to load lookup options:', e);
  }
}

function selectIndustry(val: string) {
  form.industry = val;
  industryOpen.value = false;
  markTouched('industry');
}

function onIndustryBlur() {
  markTouched('industry');
  // Small delay to allow option mousedown to fire first
  setTimeout(() => {
    industryOpen.value = false;
  }, 100);
}

function handleIndustryClickOutside(e: MouseEvent) {
  if (industryOpen.value && industryRef.value && !industryRef.value.contains(e.target as HTMLElement)) {
    industryOpen.value = false;
  }
}

function handleIndustryKeydown(e: KeyboardEvent) {
  if (e.key === 'Escape' && industryOpen.value) {
    industryOpen.value = false;
  }
}

onMounted(() => {
  document.addEventListener('mousedown', handleIndustryClickOutside);
  document.addEventListener('keydown', handleIndustryKeydown);
});

onUnmounted(() => {
  document.removeEventListener('mousedown', handleIndustryClickOutside);
  document.removeEventListener('keydown', handleIndustryKeydown);
  if (avatarPreview.value?.startsWith('blob:')) {
    URL.revokeObjectURL(avatarPreview.value);
  }
});

const form = reactive({
  partner_name: '',
  organization_type: '',
  partnership_type: '',
  industry: '',
  status: 'active',
  email: '',
  phone: '',
  website: '',
  start_date: '',
  end_date: '',
  address: '',
  description: '',
  avatarUrl: '',
});

const avatarPreview = ref<string | null>(null);
const avatarInputRef = ref<HTMLInputElement | null>(null);
const isDragOver = ref(false);
const avatarFile = ref<File | null>(null);

function handleFileChange(e: Event) {
  const file = (e.target as HTMLInputElement).files?.[0];
  if (file) processAvatarFile(file);
}

function handleDrop(e: DragEvent) {
  isDragOver.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) processAvatarFile(file);
}

function processAvatarFile(file: File) {
  delete errors.logo;
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];

  if (!allowedTypes.includes(file.type)) {
    errors.logo = 'Logo must be a JPG, PNG, or WebP image.';
    return;
  }

  if (file.size > 2 * 1024 * 1024) {
    errors.logo = 'Logo must not be larger than 2MB.';
    return;
  }

  avatarFile.value = file;
  const previewUrl = URL.createObjectURL(file);
  if (avatarPreview.value?.startsWith('blob:')) {
    URL.revokeObjectURL(avatarPreview.value);
  }
  avatarPreview.value = previewUrl;
  form.avatarUrl = previewUrl;
}

function removeAvatar() {
  if (avatarPreview.value?.startsWith('blob:')) {
    URL.revokeObjectURL(avatarPreview.value);
  }
  avatarPreview.value = null;
  form.avatarUrl = '';
  avatarFile.value = null;
  if (avatarInputRef.value) avatarInputRef.value.value = '';
}

const errors = reactive<Record<string, string>>({});
const touched = reactive<Record<string, boolean>>({});

function markTouched(field: string) {
  touched[field] = true;
}

function ensureValueInOptions(options: string[], value: string | null | undefined): string[] {
  if (value && !options.includes(value)) {
    return [value, ...options];
  }
  return options;
}

function populateFormFromPartner(partner: Partner) {
  form.partner_name = partner.name;
  form.organization_type = partner.sector;
  form.partnership_type = partner.partnership_type || '';
  form.industry = partner.industry;
  form.status = partner.status.toLowerCase();
  form.email = partner.email || '';
  form.phone = partner.phone || '';
  form.website = partner.website || '';
  form.start_date = toDateInput(partner.start_date);
  form.end_date = toDateInput(partner.end_date);
  form.address = partner.address || '';
  form.description = partner.description || '';
  form.avatarUrl = partner.avatarUrl || '';
  avatarFile.value = null;
  avatarPreview.value = partner.avatarUrl || null;

  // Ensure the current values appear in the dropdown options
  organizationTypeOptions.value = ensureValueInOptions(organizationTypeOptions.value, partner.sector);
  partnershipTypeOptions.value = ensureValueInOptions(partnershipTypeOptions.value, partner.partnership_type);
  industryOptions.value = ensureValueInOptions(industryOptions.value, partner.industry);

  if (form.status === 'lead') form.status = 'active';
  if (form.status === 'churned') form.status = 'inactive';
  if (form.status === 'planning') form.status = 'active';
}

function resetForm() {
  form.partner_name = '';
  form.organization_type = '';
  form.partnership_type = '';
  form.industry = '';
  form.status = 'active';
  form.email = '';
  form.phone = '';
  form.website = '';
  form.start_date = '';
  form.end_date = '';
  form.address = '';
  form.description = '';
  form.avatarUrl = '';
  avatarFile.value = null;
  avatarPreview.value = null;
}

watch(() => props.visible, (val) => {
  if (val) {
    loadLookupOptions();
    if (props.partner) {
      populateFormFromPartner(props.partner);
    } else {
      resetForm();
    }
    industryOpen.value = false;
    Object.keys(errors).forEach((k) => delete errors[k]);
    Object.keys(touched).forEach((k) => delete touched[k]);
  }
});

watch(() => props.partner, (partner) => {
  // Re-populate form when background fetch returns full data
  if (partner && props.visible) {
    populateFormFromPartner(partner);
  }
});

const fieldClass = (field: string) => {
  const base = 'appearance-none w-full border rounded-xl px-4 py-2.5 text-sm bg-white placeholder:text-slate-400 outline-none transition-all duration-200';
  if (errors[field] && touched[field]) {
    return `${base} border-red-300 bg-red-50 focus:border-red-400 focus:ring-2 focus:ring-red-200`;
  }
  return `${base} border-slate-200 hover:border-slate-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20`;
};

function validate(): boolean {
  Object.keys(errors).forEach((k) => delete errors[k]);
  let valid = true;

  // Partner Name
  if (!form.partner_name.trim()) {
    errors.partner_name = 'Partner name is required';
    valid = false;
  }

  // Organization Type
  if (!form.organization_type) {
    errors.organization_type = 'Organization type is required';
    valid = false;
  }

  // Partnership Type
  if (!form.partnership_type) {
    errors.partnership_type = 'Partnership type is required';
    valid = false;
  }

  // Industry
  if (!form.industry) {
    errors.industry = 'Industry is required';
    valid = false;
  }

  // Email
  if (!form.email.trim()) {
    errors.email = 'Email is required';
    valid = false;
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
    errors.email = 'Enter a valid email address';
    valid = false;
  }

  // Phone
  if (!form.phone.trim()) {
    errors.phone = 'Phone number is required';
    valid = false;
  } else if (!/^[\d\s\-+()]{7,20}$/.test(form.phone.trim())) {
    errors.phone = 'Enter a valid phone number';
    valid = false;
  }

  // Website (optional, but validate format if provided)
  if (form.website && !/^https?:\/\/.+/.test(form.website)) {
    errors.website = 'Enter a valid URL (e.g. https://example.com)';
    valid = false;
  }

  // Start Date
  if (!form.start_date) {
    errors.start_date = 'Start date is required';
    valid = false;
  }

  // End Date
  if (!form.end_date) {
    errors.end_date = 'End date is required';
    valid = false;
  } else if (form.start_date && form.end_date && form.end_date <= form.start_date) {
    errors.end_date = 'End date must be after start date';
    valid = false;
  }

  return valid;
}

function handleSubmit() {
  // Mark all fields as touched to show validation errors
  const allFields = [
    'partner_name', 'organization_type', 'partnership_type',
    'industry', 'email', 'phone', 'website', 'start_date', 'end_date',
  ];
  allFields.forEach((f) => (touched[f] = true));

  if (!validate()) return;

  const data: Record<string, string | File | null> = {
    partner_name: form.partner_name,
    organization_type: form.organization_type,
    partnership_type: form.partnership_type,
    industry: form.industry,
    email: form.email,
    phone: form.phone,
    website: form.website,
    start_date: form.start_date,
    end_date: form.end_date,
    address: form.address,
    description: form.description,
    logoFile: avatarFile.value,
  };
  // Don't send 'expiring' or 'expired' — they are read-only, managed by the DB trigger
  if (!['expiring', 'expired'].includes(form.status)) {
    data.status = form.status;
  }
  emit('save', data);
}

function handleBackdropClick(e: MouseEvent) {
  if ((e.target as HTMLElement).classList.contains('modal-backdrop')) {
    emit('close');
  }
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

.dropdown-slide-enter-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}
.dropdown-slide-leave-active {
  transition: opacity 0.1s ease, transform 0.1s ease;
}
.dropdown-slide-enter-from {
  opacity: 0;
  transform: translateY(-6px);
}
.dropdown-slide-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}
</style>
