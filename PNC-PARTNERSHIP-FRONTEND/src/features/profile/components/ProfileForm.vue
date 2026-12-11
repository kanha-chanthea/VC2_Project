<template>
  <form @submit.prevent="handleSubmit" class="space-y-5">
    <!-- Success Toast -->
    <Transition
      enter-active-class="transform transition-all duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      leave-active-class="transform transition-all duration-200 ease-in"
      leave-to-class="translate-y-2 opacity-0"
    >
      <div
        v-if="successMessage"
        class="flex items-center gap-3 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-sm"
      >
        <svg class="w-4.5 h-4.5 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium">{{ successMessage }}</span>
        <button
          type="button"
          class="ml-auto flex-shrink-0 hover:opacity-70 transition-opacity"
          @click="successMessage = ''"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </Transition>

    <!-- Personal Information -->
    <div class="bg-white rounded-lg border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="px-5 py-3.5 border-b border-slate-100">
        <h3 class="text-sm font-semibold text-slate-900">Personal Information</h3>
      </div>

      <div class="px-5 py-4 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label for="firstName" class="block text-xs font-medium text-slate-600 mb-1">
              First Name
            </label>
            <input
              id="firstName"
              v-model="form.firstName"
              type="text"
              required
              class="block w-full px-3 py-2 rounded-lg border text-sm placeholder-slate-400
                     transition-all duration-200
                     focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500
                     disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed"
              :class="[fieldErrors.firstName ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
              :disabled="submitting"
              placeholder="John"
              @input="clearFieldError('firstName')"
            />
            <p v-if="fieldErrors.firstName" class="mt-1 text-xs text-red-500">{{ fieldErrors.firstName }}</p>
          </div>
          <div>
            <label for="lastName" class="block text-xs font-medium text-slate-600 mb-1">
              Last Name
            </label>
            <input
              id="lastName"
              v-model="form.lastName"
              type="text"
              required
              class="block w-full px-3 py-2 rounded-lg border text-sm placeholder-slate-400
                     transition-all duration-200
                     focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500
                     disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed"
              :class="[fieldErrors.lastName ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
              :disabled="submitting"
              placeholder="Doe"
              @input="clearFieldError('lastName')"
            />
            <p v-if="fieldErrors.lastName" class="mt-1 text-xs text-red-500">{{ fieldErrors.lastName }}</p>
          </div>
        </div>

        <div>
          <label for="email" class="block text-xs font-medium text-slate-600 mb-1">
            Email Address
          </label>
          <input
            id="email"
            v-model="form.email"
            type="email"
            required
            class="block w-full px-3 py-2 rounded-lg border text-sm placeholder-slate-400
                   transition-all duration-200
                   focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500
                   disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed"
            :class="[fieldErrors.email ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
            :disabled="submitting"
            placeholder="john.doe@example.com"
            @input="clearFieldError('email')"
          />
          <p v-if="fieldErrors.email" class="mt-1 text-xs text-red-500">{{ fieldErrors.email }}</p>
        </div>

        <div>
          <label for="phone" class="block text-xs font-medium text-slate-600 mb-1">
            Phone Number
          </label>
          <input
            id="phone"
            v-model="form.phone"
            type="tel"
            class="block w-full px-3 py-2 rounded-lg border text-sm placeholder-slate-400
                   transition-all duration-200
                   focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500
                   disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed"
            :class="[fieldErrors.phone ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
            :disabled="submitting"
            placeholder="+1 (555) 123-4567"
            @input="clearFieldError('phone')"
          />
          <p v-if="fieldErrors.phone" class="mt-1 text-xs text-red-500">{{ fieldErrors.phone }}</p>
        </div>
      </div>
    </div>

    <!-- Organization Details -->
    <div class="bg-white rounded-lg border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="px-5 py-3.5 border-b border-slate-100">
        <h3 class="text-sm font-semibold text-slate-900">Organization Details</h3>
      </div>

      <div class="px-5 py-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Department</label>
            <div class="flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/80 text-sm text-slate-700">
              <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Z" />
              </svg>
              <span>{{ form.department }}</span>
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Role</label>
            <div class="flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/80 text-sm text-slate-700">
              <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
              </svg>
              <span>{{ form.role }}</span>
            </div>
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Member Since</label>
            <div class="flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-slate-50/80 text-sm text-slate-700">
              <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
              </svg>
              <span>{{ formatDate(form.joinedAt) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Error Toast -->
    <Transition
      enter-active-class="transform transition-all duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      leave-active-class="transform transition-all duration-200 ease-in"
      leave-to-class="translate-y-2 opacity-0"
    >
      <div
        v-if="error"
        class="flex items-center gap-3 px-4 py-3 rounded-lg bg-red-50 border border-red-200/80 text-red-700 text-sm"
      >
        <svg class="w-4.5 h-4.5 text-red-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ error }}</span>
      </div>
    </Transition>

    <!-- Actions Bar -->
    <div class="flex items-center justify-end gap-3">
      <button
        type="button"
        class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-lg
               hover:bg-slate-50 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500/30
               transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
        :disabled="submitting"
        @click="resetForm"
      >
        Reset
      </button>
      <button
        type="submit"
        class="inline-flex items-center justify-center px-5 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg
               hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500
               transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
        :disabled="submitting || !isDirty"
      >
        {{ submitting ? 'Saving...' : 'Save Changes' }}
      </button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref, reactive, watch, computed, onMounted } from "vue";
import { useProfileStore } from "../store";
import type { Profile } from "../service";
import { formatDate } from "../utils";

const profileStore = useProfileStore();

const submitting = ref(false);
const successMessage = ref("");
const error = ref<string | null>(null);

const fieldErrors = reactive<Record<string, string>>({
  firstName: "",
  lastName: "",
  email: "",
  phone: "",
});

const form = reactive<Profile>({
  id: "",
  firstName: "",
  lastName: "",
  username: "",
  email: "",
  phone: "",
  avatarUrl: null,
  coverUrl: null,
  department: "",
  role: "",
  joinedAt: "",
  dateOfBirth: "",
  gender: "",
  country: "",
  city: "",
  address: "",
  biography: "",
  status: "active",
  socialLinks: { facebook: "", github: "", linkedin: "", twitter: "", website: "" },
  stats: { totalProjects: 0, completedTasks: 0, followers: 0, following: 0, loginCount: 0 },
});

const initialForm = reactive<Profile>({ ...form });

onMounted(() => {
  if (profileStore.profile) {
    Object.assign(form, profileStore.profile);
    Object.assign(initialForm, profileStore.profile);
  }
});

watch(
  () => profileStore.profile,
  (profile) => {
    if (profile) {
      Object.assign(form, profile);
      Object.assign(initialForm, profile);
    }
  },
  { deep: true }
);

const isDirty = computed(() => {
  return (
    form.firstName !== initialForm.firstName ||
    form.lastName !== initialForm.lastName ||
    form.email !== initialForm.email ||
    form.phone !== initialForm.phone
  );
});

function clearFieldError(field: string) {
  fieldErrors[field] = "";
}

function validate(): boolean {
  let valid = true;
  fieldErrors.firstName = "";
  fieldErrors.lastName = "";
  fieldErrors.email = "";
  fieldErrors.phone = "";

  if (!form.firstName.trim()) {
    fieldErrors.firstName = "First name is required.";
    valid = false;
  }
  if (!form.lastName.trim()) {
    fieldErrors.lastName = "Last name is required.";
    valid = false;
  }
  if (!form.email.trim()) {
    fieldErrors.email = "Email is required.";
    valid = false;
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
    fieldErrors.email = "Please enter a valid email address.";
    valid = false;
  }
  if (form.phone && !/^[\d\s\-+()]{7,20}$/.test(form.phone)) {
    fieldErrors.phone = "Please enter a valid phone number.";
    valid = false;
  }

  return valid;
}

function resetForm() {
  Object.assign(form, initialForm);
  successMessage.value = "";
  error.value = null;
  Object.keys(fieldErrors).forEach((k) => (fieldErrors[k] = ""));
}

async function handleSubmit() {
  if (submitting.value || !isDirty.value) return;
  if (!validate()) return;

  submitting.value = true;
  error.value = null;
  successMessage.value = "";

  try {
    await profileStore.updateProfile({
      firstName: form.firstName,
      lastName: form.lastName,
      email: form.email,
      phone: form.phone,
    });
    Object.assign(initialForm, form);
    successMessage.value = "Profile updated successfully!";
    setTimeout(() => {
      successMessage.value = "";
    }, 4000);
  } catch (e) {
    error.value = e instanceof Error ? e.message : "Failed to update profile";
  } finally {
    submitting.value = false;
  }
}
</script>
