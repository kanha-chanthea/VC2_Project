<script setup lang="ts">
import { reactive, watch, ref, computed, onMounted, onUnmounted } from "vue";
import type { ContactData } from "../../../services/types";
import apiClient from "../../../services/api";

const props = defineProps<{
  visible: boolean;
  contact: ContactData | null;
  saving?: boolean;
}>();

const emit = defineEmits<{
  (e: "close"): void;
  (e: "save", data: {
    partner_id: number;
    contacts: Array<{
      full_name: string;
      position: string;
      email: string;
      phone: string[];
      is_primary: boolean;
      is_active: boolean;
    }>;
  }): void;
}>();

interface PartnerOption {
  id: number;
  partner_name: string;
}

const partners = ref<PartnerOption[]>([]);
const loadingPartners = ref(false);
const partnersLoaded = ref(false);
const partnerDropdownOpen = ref(false);
const partnerSearchQuery = ref("");
const partnerDropdownRef = ref<HTMLElement | null>(null);
const partnerTriggerRef = ref<HTMLElement | null>(null);
const modalBodyRef = ref<HTMLElement | null>(null);
const dropdownPosition = reactive({ top: 0, left: 0, width: 0 });
const touched = reactive<Record<string, boolean>>({});

interface PersonEntry {
  full_name: string;
  position: string;
  email: string;
  phone: string[];
  is_primary: boolean | null;
  is_active: boolean;
}

const form = reactive({
  partner_id: 0 as number,
  persons: [] as PersonEntry[],
});

const errors = reactive<Record<string, string>>({});
const personErrors = reactive<Record<string, Record<string, string>>>({});

const isEditing = computed(() => !!props.contact);

const totalPersons = computed(() => form.persons.length);

const selectedPartnerName = computed(() => {
  if (!form.partner_id) return "";
  const found = partners.value.find((p) => p.id === form.partner_id);
  return found ? found.partner_name : "";
});

const filteredPartners = computed(() => {
  const q = partnerSearchQuery.value.trim().toLowerCase();
  if (!q) return partners.value;
  return partners.value.filter((p) =>
    p.partner_name.toLowerCase().includes(q),
  );
});

function updateDropdownPosition() {
  if (partnerTriggerRef.value) {
    const rect = partnerTriggerRef.value.getBoundingClientRect();
    dropdownPosition.top = rect.bottom + 4;
    dropdownPosition.left = rect.left;
    dropdownPosition.width = rect.width;
  }
}

function togglePartnerDropdown() {
  if (!loadingPartners.value) {
    const willOpen = !partnerDropdownOpen.value;
    if (willOpen) {
      updateDropdownPosition();
    }
    partnerDropdownOpen.value = willOpen;
    if (willOpen) {
      partnerSearchQuery.value = "";
    }
  }
}

function selectPartner(partner: PartnerOption) {
  form.partner_id = partner.id;
  partnerDropdownOpen.value = false;
  markTouched("partner_id");
}

function onPartnerDropdownKeydown(e: KeyboardEvent) {
  if (e.key === "Escape") {
    partnerDropdownOpen.value = false;
  }
}

function handleClickOutside(e: MouseEvent) {
  if (
    partnerDropdownOpen.value &&
    partnerDropdownRef.value &&
    !partnerDropdownRef.value.contains(e.target as Node)
  ) {
    partnerDropdownOpen.value = false;
  }
}

onMounted(() => {
  document.addEventListener("click", handleClickOutside, true);
});

onUnmounted(() => {
  document.removeEventListener("click", handleClickOutside, true);
});

function createEmptyPerson(): PersonEntry {
  return {
    full_name: "",
    position: "",
    email: "",
    phone: [""],
    is_primary: null,
    is_active: false,
  };
}

function addPerson() {
  form.persons.push(createEmptyPerson());
}

function removePerson(index: number) {
  if (form.persons.length > 1) {
    form.persons.splice(index, 1);
    // Clean up errors for removed person
    const key = `person_${index}`;
    delete personErrors[key];
    // Shift errors for subsequent persons
    const keys = Object.keys(personErrors);
    keys.forEach((k) => {
      const match = k.match(/^person_(\d+)$/);
      if (match) {
        const idx = parseInt(match[1]);
        if (idx > index) {
          personErrors[`person_${idx - 1}`] = personErrors[k];
          delete personErrors[k];
        }
      }
    });
  }
}

async function loadPartners() {
  if (partnersLoaded.value) return;
  loadingPartners.value = true;
  try {
    const { data: response } = await apiClient.get("/partners");
    const list = (response?.data ?? []).map((p: { id: number; partner_name: string }) => ({
      id: p.id,
      partner_name: p.partner_name,
    }));
    partners.value = list;
    partnersLoaded.value = true;
  } catch (err) {
    console.error("Failed to load partners", err);
  } finally {
    loadingPartners.value = false;
  }
}

function resetForm() {
  form.partner_id = 0;
  form.persons = [createEmptyPerson()];
}

function populateFormFromContact(contact: ContactData) {
  form.partner_id = contact.partner_id;
  form.persons = [{
    full_name: contact.full_name,
    position: contact.position,
    email: contact.email,
    phone: contact.phone?.length ? [...contact.phone] : [""],
    is_primary: contact.is_primary,
    is_active: contact.status === "active",
  }];
}

watch(
  () => props.visible,
  (val) => {
    if (val) {
      loadPartners();
      if (props.contact) {
        // For editing, populate with the single contact
        populateFormFromContact(props.contact);
      } else {
        resetForm();
      }
      Object.keys(errors).forEach((k) => delete errors[k]);
      Object.keys(personErrors).forEach((k) => delete personErrors[k]);
      Object.keys(touched).forEach((k) => delete touched[k]);
    }
  },
);

// When fresh contact data arrives from background fetch, update the form smoothly
watch(
  () => props.contact,
  (newContact, oldContact) => {
    if (
      newContact &&
      props.visible &&
      isEditing.value &&
      newContact !== oldContact
    ) {
      populateFormFromContact(newContact);
    }
  },
);

function markTouched(field: string) {
  touched[field] = true;
}

function markPersonTouched(personIndex: number, field: string) {
  touched[`person_${personIndex}_${field}`] = true;
}

function validate(): boolean {
  Object.keys(errors).forEach((k) => delete errors[k]);
  Object.keys(personErrors).forEach((k) => delete personErrors[k]);
  let valid = true;

  if (!form.partner_id) {
    errors.partner_id = "Please select a partner for these contacts";
    valid = false;
  }

  if (form.persons.length === 0) {
    errors.persons = "At least one person is required";
    valid = false;
  }

  form.persons.forEach((person, index) => {
    const personKey = `person_${index}`;
    personErrors[personKey] = {};

    if (!person.full_name.trim()) {
      personErrors[personKey].full_name = "Full name is required";
      valid = false;
    }
    if (!person.position.trim()) {
      personErrors[personKey].position = "Position is required";
      valid = false;
    }
    if (person.is_primary === undefined || person.is_primary === null) {
      personErrors[personKey].is_primary = "Please select Primary or Secondary";
      valid = false;
    }
    if (!person.email.trim()) {
      personErrors[personKey].email = "Email is required";
      valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(person.email)) {
      personErrors[personKey].email = "Invalid email format";
      valid = false;
    }
    const trimmedPhones = person.phone.map((p) => p.trim()).filter(Boolean);
    if (trimmedPhones.length === 0) {
      personErrors[personKey].phone = "At least one phone number is required";
      valid = false;
    } else if (trimmedPhones.some((p) => !/^[\d\s\-+()]{7,20}$/.test(p))) {
      personErrors[personKey].phone = "Each phone must be 7-20 digits with allowed separators";
      valid = false;
    }
  });

  return valid;
}

function handleSubmit() {
  // Mark all fields as touched
  touched["partner_id"] = true;
  touched["persons"] = true;
  form.persons.forEach((_, index) => {
    ["full_name", "position", "email", "phone", "is_primary"].forEach((field) => {
      markPersonTouched(index, field);
    });
  });

  if (!validate()) return;

  const contactsPayload = form.persons.map((person) => ({
    full_name: person.full_name.trim(),
    position: person.position.trim(),
    email: person.email.trim(),
    phone: person.phone.map((p) => p.trim()).filter(Boolean),
    is_primary: person.is_primary as boolean,
    is_active: person.is_active,
  }));

  emit("save", {
    partner_id: form.partner_id,
    contacts: contactsPayload,
  });
}

function handleBackdropClick(e: MouseEvent) {
  if ((e.target as HTMLElement).classList.contains("modal-backdrop")) {
    emit("close");
  }
}

function handleKeydown(e: KeyboardEvent) {
  if (e.key === "Escape") emit("close");
}

const fieldClass = (field: string, hasError?: boolean) => {
  const base = "w-full border rounded-lg px-3.5 py-2.5 text-sm bg-white outline-none appearance-none transition-all duration-200";
  if (hasError) {
    return `${base} border-red-300 bg-red-50/50 focus:border-red-400 focus:ring-2 focus:ring-red-200`;
  }
  return `${base} border-gray-300 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 hover:border-gray-400`;
};

function addPhone(personIndex: number) {
  form.persons[personIndex].phone.push("");
}

function removePhone(personIndex: number, phoneIndex: number) {
  if (form.persons[personIndex].phone.length > 1) {
    form.persons[personIndex].phone.splice(phoneIndex, 1);
  }
}

function handlePhoneInput(personIndex: number, phoneIndex: number, value: string) {
  form.persons[personIndex].phone[phoneIndex] = value;
}
</script>

<template>
  <Teleport to="body">
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      leave-active-class="transition duration-150 ease-in"
      leave-to-class="opacity-0"
    >
      <div
        v-if="visible"
        class="modal-backdrop fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4 pt-16 sm:pt-4 overflow-y-auto"
        @click="handleBackdropClick"
        @keydown="handleKeydown"
        tabindex="-1"
      >
        <transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="opacity-0 scale-95 translate-y-4"
          leave-active-class="transition duration-150 ease-in"
          leave-to-class="opacity-0 scale-95 translate-y-4"
        >
          <div
            v-if="visible"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-4 sm:mx-0 flex flex-col max-h-[90vh]"
          >
            <!-- ========== HEADER ========== -->
            <div class="shrink-0 bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl">
              <div class="flex items-center justify-between px-6 pt-5 pb-4">
                <div>
                  <h2 class="text-lg font-bold text-white">
                    {{ isEditing ? "Edit contact" : "Add contacts" }}
                  </h2>
                </div>
                <button
                  @click="emit('close')"
                  class="p-2 rounded-xl text-blue-100 hover:text-white hover:bg-white/10 transition-all"
                  title="Close"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- ========== BODY ========== -->
            <div ref="modalBodyRef" class="flex-1 overflow-y-auto px-6 py-5 space-y-5 form-body-scroll" @scroll.passive="updateDropdownPosition">
              <form id="contact-form" @submit.prevent="handleSubmit" novalidate class="space-y-5">
                <!-- Partner (Custom Floating Dropdown) -->
                <div ref="partnerDropdownRef" class="relative">
                  <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Partner <span class="text-red-500">*</span>
                  </label>
                  <!-- Dropdown trigger button -->
                  <button
                    ref="partnerTriggerRef"
                    type="button"
                    @click="togglePartnerDropdown"
                    @blur="markTouched('partner_id')"
                    :class="[
                      'w-full flex items-center justify-between gap-2 rounded-lg px-3.5 py-2.5 text-sm bg-white outline-none transition-all duration-200 border',
                      errors.partner_id && touched.partner_id
                        ? 'border-red-300 bg-red-50/50'
                        : 'border-gray-300 hover:border-gray-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100',
                      partnerDropdownOpen ? 'border-blue-400 ring-2 ring-blue-100' : '',
                    ]"
                    :disabled="loadingPartners"
                  >
                    <span :class="form.partner_id ? 'text-gray-900 font-medium' : 'text-gray-400'">
                      <template v-if="loadingPartners">
                        <span class="flex items-center gap-2">
                          <svg class="animate-spin w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                          </svg>
                          Loading partners...
                        </span>
                      </template>
                      <template v-else>
                        {{ selectedPartnerName || 'Select a partner' }}
                      </template>
                    </span>
                    <svg
                      class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0"
                      :class="{ 'rotate-180': partnerDropdownOpen }"
                      fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>

                  <!-- Error message -->
                  <p v-if="errors.partner_id && touched.partner_id" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.partner_id }}
                  </p>

                  <!-- Floating dropdown panel (fixed to avoid body overflow clipping) -->
                  <transition
                    enter-active-class="transition duration-150 ease-out"
                    enter-from-class="opacity-0 -translate-y-2"
                    leave-active-class="transition duration-100 ease-in"
                    leave-to-class="opacity-0 -translate-y-2"
                  >
                    <div
                      v-if="partnerDropdownOpen"
                      class="fixed z-[10] bg-white rounded-xl border border-gray-200 shadow-xl overflow-hidden"
                      :style="{
                        top: dropdownPosition.top + 'px',
                        left: dropdownPosition.left + 'px',
                        width: dropdownPosition.width + 'px',
                      }"
                      @keydown="onPartnerDropdownKeydown"
                    >
                      <!-- Options list (scrollable) -->
                      <div class="max-h-48 overflow-y-auto py-1">
                        <button
                          v-for="partner in filteredPartners"
                          :key="partner.id"
                          type="button"
                          @click="selectPartner(partner)"
                          :class="[
                            'w-full text-left px-4 py-2.5 text-sm transition-colors duration-100 flex items-center gap-3',
                            partner.id === form.partner_id
                              ? 'bg-blue-50 text-blue-700 font-medium'
                              : 'text-gray-700 hover:bg-gray-50',
                          ]"
                        >
                          <svg
                            v-if="partner.id === form.partner_id"
                            class="w-4 h-4 text-blue-600 shrink-0"
                            fill="currentColor" viewBox="0 0 20 20"
                          >
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                          </svg>
                          <span v-else class="w-4 h-4 shrink-0" />
                          <span class="truncate">{{ partner.partner_name }}</span>
                        </button>
                        <div
                          v-if="filteredPartners.length === 0"
                          class="px-4 py-8 text-sm text-gray-400 text-center"
                        >
                          No partners found
                        </div>
                      </div>
                    </div>
                  </transition>
                </div>

                <div class="border-t border-gray-100" />

                <!-- ========== PERSONS LIST ========== -->
                <div>
                  <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                      <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                      </svg>
                      <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">People ({{ totalPersons }})</span>
                    </div>
                  </div>

                  <div class="space-y-4">
                    <div
                      v-for="(person, pIdx) in form.persons"
                      :key="pIdx"
                      class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200 overflow-hidden"
                    >
                      <!-- Person header -->
                      <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-gray-50 to-gray-100/50 border-b border-gray-100">
                        <div class="flex items-center gap-2">
                          <span class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 text-xs font-bold flex items-center justify-center">
                            {{ pIdx + 1 }}
                          </span>
                          <span class="text-sm font-semibold text-gray-700">
                            {{ person.full_name || `Person ${pIdx + 1}` }}
                          </span>
                        </div>
                        <button
                          v-if="form.persons.length > 1"
                          type="button"
                          @click="removePerson(pIdx)"
                          class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all"
                          title="Remove this person"
                        >
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </button>
                      </div>

                      <!-- Person fields -->
                      <div class="p-4 space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                          <!-- Full Name -->
                          <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">
                              Full Name <span class="text-red-400">*</span>
                            </label>
                            <input
                              v-model="person.full_name"
                              type="text"
                              placeholder="Enter full name"
                              @blur="markPersonTouched(pIdx, 'full_name')"
                              :class="fieldClass('full_name', !!(personErrors[`person_${pIdx}`]?.full_name && touched[`person_${pIdx}_full_name`]))"
                            />
                            <p v-if="personErrors[`person_${pIdx}`]?.full_name && touched[`person_${pIdx}_full_name`]" class="text-xs text-red-500 mt-1">
                              {{ personErrors[`person_${pIdx}`].full_name }}
                            </p>
                          </div>

                          <!-- Position -->
                          <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">
                              Position <span class="text-red-400">*</span>
                            </label>
                            <input
                              v-model="person.position"
                              type="text"
                              placeholder="Enter position"
                              @blur="markPersonTouched(pIdx, 'position')"
                              :class="fieldClass('position', !!(personErrors[`person_${pIdx}`]?.position && touched[`person_${pIdx}_position`]))"
                            />
                            <p v-if="personErrors[`person_${pIdx}`]?.position && touched[`person_${pIdx}_position`]" class="text-xs text-red-500 mt-1">
                              {{ personErrors[`person_${pIdx}`].position }}
                            </p>
                          </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                          <!-- Email -->
                          <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1 ">
                              Email Address <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                              </div>
                              <input
                                v-model="person.email"
                                type="email"
                                placeholder="Enter email"
                                @blur="markPersonTouched(pIdx, 'email')"
                                :class="fieldClass('email', !!(personErrors[`person_${pIdx}`]?.email && touched[`person_${pIdx}_email`]))"
                              />
                            </div>
                            <p v-if="personErrors[`person_${pIdx}`]?.email && touched[`person_${pIdx}_email`]" class="text-xs text-red-500 mt-1">
                              {{ personErrors[`person_${pIdx}`].email }}
                            </p>
                          </div>

                          <!-- Phone -->
                          <div>
                            <div class="flex items-center justify-between mb-1">
                              <label class="block text-xs font-medium text-gray-600">
                                Phone Number<span class="text-red-400">*</span>
                              </label>
                              <button
                                type="button"
                                @click="addPhone(pIdx)"
                                class="text-xs font-medium text-blue-600 hover:text-blue-700 transition-colors"
                              >
                                + Add
                              </button>
                            </div>
                            <div class="space-y-1.5">
                              <div
                                v-for="(_, phIdx) in person.phone"
                                :key="phIdx"
                                class="relative"
                              >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                </div>
                                <input
                                  :value="person.phone[phIdx]"
                                  @input="handlePhoneInput(pIdx, phIdx, ($event.target as HTMLInputElement).value)"
                                  type="text"
                                  placeholder="Enter phone number"
                                  @blur="markPersonTouched(pIdx, 'phone')"
                                  :class="fieldClass('phone', !!(personErrors[`person_${pIdx}`]?.phone && touched[`person_${pIdx}_phone`]))"
                                />
                                <button
                                  v-if="person.phone.length > 1"
                                  type="button"
                                  @click="removePhone(pIdx, phIdx)"
                                  class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-gray-400 hover:text-red-500 transition-colors"
                                >
                                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                  </svg>
                                </button>
                              </div>
                            </div>
                            <p v-if="personErrors[`person_${pIdx}`]?.phone && touched[`person_${pIdx}_phone`]" class="text-xs text-red-500 mt-1">
                              {{ personErrors[`person_${pIdx}`].phone }}
                            </p>
                          </div>
                        </div>

                        <!-- ===== STATUS (Active checkbox) above PRIORITY ===== -->
                        <div>
                          <div class="flex items-center justify-between mb-2.5">
                            <label class="block text-xs font-medium text-gray-600">
                              Status
                            </label>
                          </div>
                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                              <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg border border-gray-300 bg-white hover:border-gray-400 hover:bg-gray-50/50 transition-all cursor-pointer select-none group focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 outline-none">
                                <input
                                  v-model="person.is_active"
                                  type="checkbox"
                                  class="w-4 h-4 rounded border-gray-300 cursor-pointer"
                                />
                                <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 flex items-center gap-1.5">
                                  Active Status
                                </span>
                              </label>
                            </div>
                          </div>
                        </div>

                        <!-- ===== PRIORITY below STATUS ===== -->
                        <div>
                          <div class="mb-2.5">
                            <label class="text-xs font-semibold text-gray-600 flex items-center gap-1.5">
                              Priority <span class="text-red-400">*</span>
                            </label>
                          </div>
                          <div class="flex flex-wrap items-center gap-3">
                            <!-- Primary radio -->
                            <label
                              class="flex items-center gap-2.5 px-3.5 py-2 rounded-lg border bg-white transition-all cursor-pointer select-none group flex-1 sm:flex-none focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 outline-none"
                              :class="person.is_primary === true ? 'border-gray-400 bg-gray-50 ring-1 ring-gray-300 shadow-sm' : 'border-gray-300 hover:border-gray-400 hover:bg-gray-50/50'"
                            >
                              <input
                                :value="true"
                                v-model="person.is_primary"
                                type="radio"
                                :name="`primary-${pIdx}`"
                                @blur="markPersonTouched(pIdx, 'is_primary')"
                                class="w-8 h-4 border-gray-300  cursor-pointer"
                              />
                              <span class="text-sm font-medium transition-colors" :class="person.is_primary === true ? 'text-gray-900' : 'text-gray-700 group-hover:text-gray-900'">
                                <span class="flex items-center gap-1.5">
                                  Primary
                                </span>
                              </span>
                            </label>

                            <!-- Secondary radio -->
                            <label
                              class="flex items-center gap-2.5 px-3.5 py-2 rounded-lg border bg-white transition-all cursor-pointer select-none group flex-1 sm:flex-none focus-within:border-blue-400 focus-within:ring-2 focus-within:ring-blue-100 outline-none"
                              :class="person.is_primary === false ? 'border-slate-300 bg-slate-50/50 ring-1 ring-slate-400/30 shadow-sm' : 'border-gray-300 hover:border-gray-400 hover:bg-gray-50/50'"
                            >
                              <input
                                :value="false"
                                v-model="person.is_primary"
                                type="radio"
                                :name="`primary-${pIdx}`"
                                @blur="markPersonTouched(pIdx, 'is_primary')"
                                class="w-7 h-4 border-gray-300 text-slate-500 cursor-pointer"
                              />
                              <span class="text-sm font-medium transition-colors" :class="person.is_primary === false ? 'text-slate-700' : 'text-gray-700 '">
                                <span class="flex items-center gap-1.5">
                                  Secondary
                                </span>
                              </span>
                            </label>
                          </div>
                          <p v-if="personErrors[`person_${pIdx}`]?.is_primary && touched[`person_${pIdx}_is_primary`]" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            {{ personErrors[`person_${pIdx}`].is_primary }}
                          </p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <p v-if="errors.persons" class="text-xs text-red-500 mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    {{ errors.persons }}
                  </p>
                </div>

                <!-- Add Person Button (hidden when editing a single contact) -->
                <div v-if="!isEditing" class="flex justify-center pt-1">
                  <button
                    type="button"
                    @click="addPerson"
                    class="w-full py-3 text-sm font-medium text-blue-600 bg-blue-50 border-2 border-dashed border-blue-200 rounded-xl hover:bg-blue-100 hover:border-blue-300 hover:text-blue-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-400/30"
                  >
                    Add Person
                  </button>
                </div>
              </form>
            </div>

            <!-- ========== FOOTER ========== -->
            <div class="shrink-0 bg-white rounded-b-2xl border-t border-gray-100 px-6 py-4">
              <div class="flex items-center justify-end gap-3">
                <button
                  @click="emit('close')" title="Cancel"
                  class="px-5 py-2.5 text-sm font-semibold text-white bg-red-600 border-2 border-red-600 rounded-xl hover:bg-red-700 transition-all duration-150"
                >
                  Cancel
                </button>
                <button
                  @click="handleSubmit"
                  :disabled="saving" title="Save contacts"
                  class="px-6 py-2.5 text-sm font-semibold text-white rounded-xl transition-all duration-150 shadow-sm bg-blue-600 hover:bg-blue-700 hover:shadow-md"
                  :class="saving ? 'opacity-70 cursor-not-allowed' : 'hover:shadow-md'"
                >
                  <span v-if="saving" class="flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    Saving {{ totalPersons }} {{ totalPersons === 1 ? 'person' : 'people' }}...
                  </span>
                  <span v-else>
                    <template v-if="isEditing">Update</template>
                    <template v-else>
                      Create{{ totalPersons > 1 ? ` All (${totalPersons})` : '' }}
                    </template>
                  </span>
                </button>
              </div>
            </div>
          </div>
        </transition>
      </div>
    </transition>
  </Teleport>
</template>

<style scoped>
.modal-enter-active {
    transition: opacity 0.2s ease-out;
}
.modal-leave-active {
    transition: opacity 0.15s ease-in;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-active .animate-in {
    animation: modalSlideIn 0.25s ease-out;
}
.modal-leave-active .animate-in {
    animation: modalSlideOut 0.15s ease-in;
}

@keyframes modalSlideIn {
    from {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
    to {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
}

@keyframes modalSlideOut {
    from {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
    to {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
}
</style>
