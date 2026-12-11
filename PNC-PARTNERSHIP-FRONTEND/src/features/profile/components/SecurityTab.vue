<template>
  <form @submit.prevent="handleSubmit" class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
          <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
          </svg>
        </div>
        <div>
          <h3 class="text-sm font-semibold text-slate-900">Change Password</h3>
          <p class="text-xs text-slate-500">Ensure your account is using a strong password</p>
        </div>
      </div>

      <div class="px-6 py-5 space-y-5">
        <div>
          <label class="block text-xs font-medium text-slate-600 mb-1.5">Current Password</label>
          <div class="relative">
            <input
              v-model="form.currentPassword"
              :type="showCurrent ? 'text' : 'password'"
              class="block w-full px-3.5 py-2.5 pr-11 rounded-xl border text-sm placeholder-slate-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
              :class="[fieldErrors.currentPassword ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
              placeholder="Enter current password"
              @input="clearFieldError('currentPassword')"
            />
            <button
              type="button"
              class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors"
              @click="showCurrent = !showCurrent"
              :aria-label="showCurrent ? 'Hide current password' : 'Show current password'"
              :title="showCurrent ? 'Hide current password' : 'Show current password'"
            >
              <svg v-if="!showCurrent" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
              </svg>
              <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </button>
          </div>
          <p v-if="fieldErrors.currentPassword" class="mt-1 text-xs text-red-500">{{ fieldErrors.currentPassword }}</p>
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-600 mb-1.5">New Password</label>
          <div class="relative">
            <input
              v-model="form.newPassword"
              :type="showNew ? 'text' : 'password'"
              class="block w-full px-3.5 py-2.5 pr-11 rounded-xl border text-sm placeholder-slate-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
              :class="[fieldErrors.newPassword ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
              placeholder="Enter new password"
              @input="clearFieldError('newPassword')"
            />
            <button
              type="button"
              class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors"
              @click="showNew = !showNew"
              :aria-label="showNew ? 'Hide new password' : 'Show new password'"
              :title="showNew ? 'Hide new password' : 'Show new password'"
            >
              <svg v-if="!showNew" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
              </svg>
              <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </button>
          </div>
          <p v-if="fieldErrors.newPassword" class="mt-1 text-xs text-red-500">{{ fieldErrors.newPassword }}</p>
          <div v-if="form.newPassword" class="mt-2 space-y-1.5">
            <div class="flex items-center gap-1.5">
              <div
                v-for="i in 4"
                :key="i"
                class="h-1.5 rounded-full flex-1 transition-all duration-300"
                :class="getStrengthBarColor(i)"
              ></div>
            </div>
            <p class="text-xs" :class="strengthColor">{{ strengthLabel }}</p>
          </div>
          <div v-if="form.newPassword" class="mt-2 space-y-1">
            <div class="flex items-center gap-1.5 text-xs" :class="checks.lowercase ? 'text-emerald-600' : 'text-slate-400'">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path v-if="checks.lowercase" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              <span>Lowercase letter</span>
            </div>
            <div class="flex items-center gap-1.5 text-xs" :class="checks.uppercase ? 'text-emerald-600' : 'text-slate-400'">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path v-if="checks.uppercase" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              <span>Uppercase letter</span>
            </div>
            <div class="flex items-center gap-1.5 text-xs" :class="checks.number ? 'text-emerald-600' : 'text-slate-400'">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path v-if="checks.number" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              <span>Number</span>
            </div>
            <div class="flex items-center gap-1.5 text-xs" :class="checks.special ? 'text-emerald-600' : 'text-slate-400'">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path v-if="checks.special" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              <span>Special character</span>
            </div>
            <div class="flex items-center gap-1.5 text-xs" :class="checks.length ? 'text-emerald-600' : 'text-slate-400'">
              <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path v-if="checks.length" stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              <span>At least 8 characters</span>
            </div>
          </div>
        </div>

        <div>
          <label class="block text-xs font-medium text-slate-600 mb-1.5">Confirm New Password</label>
          <div class="relative">
            <input
              v-model="form.confirmPassword"
              :type="showConfirm ? 'text' : 'password'"
              class="block w-full px-3.5 py-2.5 pr-11 rounded-xl border text-sm placeholder-slate-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"
              :class="[fieldErrors.confirmPassword ? 'border-red-300 bg-red-50/30' : 'border-slate-300 bg-white']"
              placeholder="Confirm new password"
              @input="clearFieldError('confirmPassword')"
            />
            <button
              type="button"
              class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors"
              @click="showConfirm = !showConfirm"
              :aria-label="showConfirm ? 'Hide confirm password' : 'Show confirm password'"
              :title="showConfirm ? 'Hide confirm password' : 'Show confirm password'"
            >
              <svg v-if="!showConfirm" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
              </svg>
              <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </button>
          </div>
          <p v-if="fieldErrors.confirmPassword" class="mt-1 text-xs text-red-500">{{ fieldErrors.confirmPassword }}</p>
          <p v-else-if="form.confirmPassword && form.newPassword !== form.confirmPassword" class="mt-1 text-xs text-red-500">
            Passwords do not match
          </p>
        </div>
      </div>
    </div>

    <Transition
      enter-active-class="transform transition-all duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      leave-active-class="transform transition-all duration-200 ease-in"
      leave-to-class="translate-y-2 opacity-0"
    >
      <div
        v-if="successMessage"
        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-sm mt-4"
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

    <Transition
      enter-active-class="transform transition-all duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      leave-active-class="transform transition-all duration-200 ease-in"
      leave-to-class="translate-y-2 opacity-0"
    >
      <div
        v-if="error"
        class="flex items-center gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200/80 text-red-700 text-sm mt-4"
      >
        <svg class="w-4.5 h-4.5 text-red-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>{{ error }}</span>
      </div>
    </Transition>

    <div class="flex items-center justify-end gap-3 mt-6">
      <button
        type="button"
        class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500/30 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
        :disabled="submitting"
        @click="resetForm" title="Clear form fields"
      >
        Clear
      </button>
      <button
        type="submit"
        class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-sm"
        :disabled="submitting || !isValid" title="Update account password"
      >
        {{ submitting ? 'Updating...' : 'Update Password' }}
      </button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref, reactive, computed } from "vue";
import { useProfileStore } from "../store";

const profileStore = useProfileStore();

const submitting = ref(false);
const successMessage = ref("");
const error = ref<string | null>(null);
const showCurrent = ref(false);
const showNew = ref(false);
const showConfirm = ref(false);

const form = reactive({
  currentPassword: "",
  newPassword: "",
  confirmPassword: "",
});

const fieldErrors = reactive<Record<string, string>>({
  currentPassword: "",
  newPassword: "",
  confirmPassword: "",
});

const checks = computed(() => ({
  lowercase: /[a-z]/.test(form.newPassword),
  uppercase: /[A-Z]/.test(form.newPassword),
  number: /\d/.test(form.newPassword),
  special: /[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]/.test(form.newPassword),
  length: form.newPassword.length >= 8,
}));

const strengthScore = computed(() => {
  let score = 0;
  if (checks.value.lowercase) score++;
  if (checks.value.uppercase) score++;
  if (checks.value.number) score++;
  if (checks.value.special) score++;
  if (checks.value.length) score++;
  return score;
});

const strengthLabel = computed(() => {
  if (strengthScore.value <= 1) return "Weak";
  if (strengthScore.value <= 2) return "Fair";
  if (strengthScore.value <= 3) return "Good";
  if (strengthScore.value <= 4) return "Strong";
  return "Very Strong";
});

const strengthColor = computed(() => {
  if (strengthScore.value <= 1) return "text-red-500";
  if (strengthScore.value <= 2) return "text-orange-500";
  if (strengthScore.value <= 3) return "text-yellow-500";
  if (strengthScore.value <= 4) return "text-emerald-500";
  return "text-emerald-600";
});

const isValid = computed(() => {
  return (
    form.currentPassword.length > 0 &&
    form.newPassword.length >= 8 &&
    form.confirmPassword === form.newPassword &&
    checks.value.lowercase &&
    checks.value.uppercase &&
    checks.value.number
  );
});

function getStrengthBarColor(barIndex: number): string {
  if (strengthScore.value >= barIndex) {
    if (strengthScore.value <= 1) return "bg-red-500";
    if (strengthScore.value <= 2) return "bg-orange-500";
    if (strengthScore.value <= 3) return "bg-yellow-500";
    return "bg-emerald-500";
  }
  return "bg-slate-200";
}

function clearFieldError(field: string) {
  fieldErrors[field] = "";
}

function resetForm() {
  form.currentPassword = "";
  form.newPassword = "";
  form.confirmPassword = "";
  successMessage.value = "";
  error.value = null;
  Object.keys(fieldErrors).forEach((k) => (fieldErrors[k] = ""));
}

function validate(): boolean {
  let valid = true;
  fieldErrors.currentPassword = "";
  fieldErrors.newPassword = "";
  fieldErrors.confirmPassword = "";

  if (!form.currentPassword) {
    fieldErrors.currentPassword = "Current password is required.";
    valid = false;
  }
  if (!form.newPassword) {
    fieldErrors.newPassword = "New password is required.";
    valid = false;
  } else if (form.newPassword.length < 8) {
    fieldErrors.newPassword = "Password must be at least 8 characters.";
    valid = false;
  } else if (!checks.value.lowercase || !checks.value.uppercase || !checks.value.number) {
    fieldErrors.newPassword = "Password must include lowercase, uppercase, and number.";
    valid = false;
  }
  if (!form.confirmPassword) {
    fieldErrors.confirmPassword = "Please confirm your new password.";
    valid = false;
  } else if (form.newPassword !== form.confirmPassword) {
    fieldErrors.confirmPassword = "Passwords do not match.";
    valid = false;
  }

  return valid;
}

async function handleSubmit() {
  if (submitting.value || !isValid.value) return;
  if (!validate()) return;

  submitting.value = true;
  error.value = null;
  successMessage.value = "";

  try {
    await profileStore.changePassword({
      currentPassword: form.currentPassword,
      newPassword: form.newPassword,
    });
    successMessage.value = "Password updated successfully!";
    form.currentPassword = "";
    form.newPassword = "";
    form.confirmPassword = "";
    setTimeout(() => {
      successMessage.value = "";
    }, 4000);
  } catch (e) {
    error.value = e instanceof Error ? e.message : "Failed to update password";
  } finally {
    submitting.value = false;
  }
}
</script>
