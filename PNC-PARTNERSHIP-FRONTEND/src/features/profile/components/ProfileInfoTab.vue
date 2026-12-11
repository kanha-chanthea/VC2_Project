<template>
  <form @submit.prevent="handleSubmit" class="space-y-6">
    <!-- Success Toast -->
    <Transition
      enter-active-class="transform transition-all duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      leave-active-class="transform transition-all duration-200 ease-in"
      leave-to-class="translate-y-2 opacity-0"
    >
      <div
        v-if="successMessage"
        class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200/70 text-emerald-700 text-sm shadow-sm"
      >
        <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
          </svg>
        </div>
        <span class="font-medium">{{ successMessage }}</span>
        <button
          type="button"
          class="ml-auto flex-shrink-0 w-7 h-7 rounded-lg hover:bg-emerald-200/50 flex items-center justify-center transition-colors"
          @click="successMessage = ''"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </Transition>

    <!-- Avatar Upload Card -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden mb-6">
      <div class="relative px-7 py-5 border-b border-slate-100 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-50/40 via-white to-indigo-50/30" />
        <div class="relative flex items-center gap-4">
          <AvatarUpload @uploaded="onAvatarUploaded" />
          <div>
            <h3 class="text-sm font-bold text-slate-900">Profile Photo</h3>
            <p class="text-xs text-slate-400 mt-0.5">Click the photo to upload a new avatar. JPG, PNG, GIF or WebP up to 5MB.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
      <!-- Decorative top bar -->
      <div class="relative h-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-400" />

      <!-- Form Body -->
      <div class="px-7 py-6 space-y-5">
        <!-- Full Name -->
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Full Name</label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none transition-colors duration-200"
              :class="fieldErrors.fullName ? 'text-red-400' : 'text-slate-400 group-focus-within:text-indigo-500'">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
              </svg>
            </div>
            <input
              v-model="fullName"
              type="text"
              class="block w-full pl-10 pr-3.5 py-3 rounded-2xl border text-sm placeholder-slate-400 transition-all duration-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed group-hover:border-slate-300"
              :class="[fieldErrors.fullName ? 'border-red-300 bg-red-50/30' : 'border-slate-200']"
              placeholder="Enter your full name"
              @input="clearFieldError('fullName')"
            />
          </div>
          <p v-if="fieldErrors.fullName" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            {{ fieldErrors.fullName }}
          </p>
        </div>

        <!-- Email & Phone Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Email Address</label>
            <div class="relative group">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none transition-colors duration-200"
                :class="fieldErrors.email ? 'text-red-400' : 'text-slate-400 group-focus-within:text-indigo-500'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
              </div>
              <input
                v-model="form.email"
                type="email"
                class="block w-full pl-10 pr-3.5 py-3 rounded-2xl border text-sm placeholder-slate-400 transition-all duration-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed group-hover:border-slate-300"
                :class="[fieldErrors.email ? 'border-red-300 bg-red-50/30' : 'border-slate-200']"
                placeholder="john@example.com"
                @input="clearFieldError('email')"
              />
            </div>
            <p v-if="fieldErrors.email" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              {{ fieldErrors.email }}
            </p>
          </div>

          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Phone Number</label>
            <div class="relative group">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none transition-colors duration-200"
                :class="fieldErrors.phone ? 'text-red-400' : 'text-slate-400 group-focus-within:text-indigo-500'">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                </svg>
              </div>
              <input
                v-model="form.phone"
                type="tel"
                class="block w-full pl-10 pr-3.5 py-3 rounded-2xl border text-sm placeholder-slate-400 transition-all duration-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed group-hover:border-slate-300"
                :class="[fieldErrors.phone ? 'border-red-300 bg-red-50/30' : 'border-slate-200']"
                placeholder="+1 (555) 123-4567"
                @input="clearFieldError('phone')"
              />
            </div>
            <p v-if="fieldErrors.phone" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              {{ fieldErrors.phone }}
            </p>
          </div>
        </div>

        <!-- Role -->
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Role</label>
          <div class="relative group">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400 transition-colors duration-200 group-focus-within:text-indigo-500">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
              </svg>
            </div>
            <input
              v-model="form.role"
              type="text"
              class="block w-full pl-10 pr-3.5 py-3 rounded-2xl border text-sm placeholder-slate-400 transition-all duration-200 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-400 disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed border-slate-200 group-hover:border-slate-300"
              placeholder="e.g. Admin, Manager"
            />
          </div>
        </div>
      </div>

      <!-- Card Footer -->
      <div class="px-7 py-4 bg-slate-50/60 border-t border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-slate-400">
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
          </svg>
          Make sure to save your changes
        </div>
        <div class="flex items-center gap-3">
          <button
            type="button"
            class="px-5 py-2.5 text-sm font-medium rounded-2xl border transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
            :class="resetFlash
              ? 'text-indigo-700 bg-indigo-50 border-indigo-200 scale-95'
              : 'text-slate-600 bg-white border-slate-200 hover:bg-slate-50 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500/30'"
            :disabled="submitting"
            @click="resetForm" title="Reset form to original values"
          >
            <span class="flex items-center gap-1.5">
              <svg
                class="w-3.5 h-3.5 transition-transform duration-200"
                :class="{ 'rotate-180': resetFlash }"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" />
              </svg>
              Reset
            </span>
          </button>
          <button
            type="submit"
            class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm shadow-indigo-200 active:scale-[0.98]"
            :disabled="submitting || !isDirty" title="Save profile changes"
          >
            {{ submitting ? 'Saving...' : 'Save Changes' }}
          </button>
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
        class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-gradient-to-r from-red-50 to-rose-50 border border-red-200/70 text-red-700 text-sm shadow-sm"
      >
        <div class="w-9 h-9 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
          </svg>
        </div>
        <span class="font-medium">{{ error }}</span>
      </div>
    </Transition>
  </form>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from "vue";
import { useProfileStore } from "../store";
import type { Profile } from "../service";
import AvatarUpload from "./AvatarUpload.vue";

const emit = defineEmits<{
  close: [];
}>();

const profileStore = useProfileStore();

// Handle avatar upload from AvatarUpload component
function onAvatarUploaded(file: File) {
  profileStore.uploadAvatar(file);
}

const submitting = ref(false);
const successMessage = ref("");
const error = ref<string | null>(null);
const resetFlash = ref(false);

const form = reactive<Profile>(JSON.parse(JSON.stringify(profileStore.profile || {})));
const initialForm = reactive<Profile>(JSON.parse(JSON.stringify(form)));

const fullName = ref("");
const initialFullName = ref("");

const fieldErrors = reactive<Record<string, string>>({
  fullName: "",
  email: "",
  phone: "",
});

function syncFullName() {
  fullName.value = `${form.firstName} ${form.lastName}`.trim();
}

onMounted(() => {
  if (profileStore.profile) {
    Object.assign(form, profileStore.profile);
    Object.assign(initialForm, profileStore.profile);
    syncFullName();
    initialFullName.value = fullName.value;
  }
});

const isDirty = computed(() => {
  return fullName.value !== initialFullName.value ||
    form.email !== initialForm.email ||
    form.phone !== initialForm.phone ||
    form.role !== initialForm.role;
});

function clearFieldError(field: string) {
  fieldErrors[field as keyof typeof fieldErrors] = "";
}

function validate(): boolean {
  let valid = true;
  fieldErrors.fullName = "";
  fieldErrors.email = "";
  fieldErrors.phone = "";

  if (!fullName.value.trim()) {
    fieldErrors.fullName = "Full name is required.";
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
  resetFlash.value = true;
  Object.assign(form, initialForm);
  syncFullName();
  successMessage.value = "";
  error.value = null;
  Object.keys(fieldErrors).forEach((k) => (fieldErrors[k] = ""));
  setTimeout(() => {
    resetFlash.value = false;
  }, 400);
}

async function handleSubmit() {
  if (submitting.value || !isDirty.value) return;
  if (!validate()) return;

  // Parse full name into first and last
  const nameParts = fullName.value.trim().split(/\s+/);
  const firstName = nameParts[0] || "";
  const lastName = nameParts.slice(1).join(" ") || "";

  submitting.value = true;
  error.value = null;
  successMessage.value = "";

  try {
    await profileStore.updateProfile({
      firstName,
      lastName,
      email: form.email,
      phone: form.phone,
      role: form.role,
    });
    Object.assign(initialForm, form);
    initialFullName.value = fullName.value;
    successMessage.value = "Profile updated successfully!";
    setTimeout(() => {
      successMessage.value = "";
      emit('close');
    }, 1500);
  } catch (e) {
    error.value = e instanceof Error ? e.message : "Failed to update profile";
  } finally {
    submitting.value = false;
  }
}

</script>
