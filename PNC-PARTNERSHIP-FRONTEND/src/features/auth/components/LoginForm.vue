<template>
  <form class="flex flex-col gap-4" @submit.prevent="onSubmit" novalidate>
    <!-- Error alerts (auto-dismiss after 3s) -->
    <Transition name="fade">
      <div v-if="authStore.error" class="p-[10px_14px] rounded-xl text-xs leading-[1.4] bg-red-50 border border-red-200 text-red-800">
        <span>{{ authStore.error }}</span>
      </div>
    </Transition>

    <Transition name="fade">
      <div v-if="fieldError" class="p-[10px_14px] rounded-xl text-xs leading-[1.4] bg-red-50 border border-red-200 text-red-800">
        <span>{{ fieldError }}</span>
      </div>
    </Transition>

    <!-- Email field -->
    <div class="flex flex-col">
      <label class="text-sm mb-[6px] font-semibold text-primary-text" for="email">Email Address</label>
      <div class="relative flex items-center group">
        <span class="absolute left-4 w-5 h-5 text-gray-400 inline-flex items-center justify-center pointer-events-none transition-colors duration-200 group-focus-within:text-blue-500" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="12" cy="7" r="4" />
          </svg>
        </span>
        <input
          id="email"
          class="w-full h-[55px] pl-12 pr-4 border border-border rounded-[14px] text-sm text-primary-text bg-white outline-none transition-[border-color,box-shadow] duration-200 placeholder:text-gray-400 placeholder:font-normal hover:border-[#93C5FD] focus:border-primary focus:shadow-[0_0_0_4px_rgba(59,130,246,0.15)]"
          :class="{ '!border-red-500/40 !shadow-[0_0_0_4px_rgba(239,68,68,0.1)]': emailError }"
          type="email"
          v-model="email"
          placeholder="Enter your email"
          autocomplete="username"
          @input="clearFieldError('email')"
        />
      </div>
      <p v-if="emailError" class="mt-[5px] ml-[2px] text-xs font-medium text-danger">{{ emailError }}</p>
    </div>

    <!-- Password field -->
    <div class="flex flex-col">
      <label class="text-sm mb-[6px] font-semibold text-primary-text" for="password">Password</label>
      <div class="relative flex items-center group">
        <span class="absolute left-4 w-5 h-5 text-gray-400 inline-flex items-center justify-center pointer-events-none transition-colors duration-200 group-focus-within:text-blue-500" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="5" y="11" width="14" height="9" rx="2" />
            <path d="M8 11V7a4 4 0 0 1 8 0v4" />
          </svg>
        </span>
        <input
          id="password"
          class="w-full h-[55px] pl-12 pr-[50px] border border-border rounded-[14px] text-sm text-primary-text bg-white outline-none transition-[border-color,box-shadow] duration-200 placeholder:text-gray-400 placeholder:font-normal hover:border-[#93C5FD] focus:border-primary focus:shadow-[0_0_0_4px_rgba(59,130,246,0.15)]"
          :class="{ '!border-red-500/40 !shadow-[0_0_0_4px_rgba(239,68,68,0.1)]': passwordError }"
          :type="showPassword ? 'text' : 'password'"
          v-model="password"
          placeholder="Enter your password"
          autocomplete="current-password"
          ref="passwordInput"
          @input="clearFieldError('password')"
        />
        <button
          type="button"
          class="absolute right-2 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-[38px] h-[38px] rounded-lg bg-transparent border-none text-slate-400 cursor-pointer transition-colors duration-200 hover:text-gray-500 hover:bg-gray-100 focus-visible:ring-2 focus-visible:ring-blue-500/40"
          @click="togglePassword"
          :aria-label="showPassword ? 'Hide password' : 'Show password'"
          :title="showPassword ? 'Hide password' : 'Show password'"
        >
          <svg v-if="!showPassword" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="w-[19px] h-[19px]">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
            <circle cx="12" cy="12" r="3" />
          </svg>
          <svg v-else viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="w-[19px] h-[19px]">
            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8 1.63-3.05 4.3-5.44 7.36-6.63" />
            <path d="M1 1l22 22" />
            <path d="M9.88 9.88A3 3 0 0 0 14.12 14.12" />
          </svg>
        </button>
      </div>
      <p v-if="passwordError" class="mt-[5px] ml-[2px] text-xs font-medium text-danger">{{ passwordError }}</p>
    </div>

    <!-- Remember + Forgot -->
    <div class="flex justify-between items-center gap-3 flex-wrap mt-[2px] mb-1">
      <label class="flex items-center gap-2 cursor-pointer select-none">
        <input type="checkbox" v-model="remember" class="w-[17px] h-[17px] accent-blue-500 cursor-pointer rounded" />
        <span class="text-sm text-gray-500 font-normal">Remember Me</span>
      </label>
      <button type="button" class="text-sm text-blue-500 font-medium bg-none border-none p-0 cursor-pointer transition-colors duration-200 hover:text-blue-600 hover:underline" @click="$emit('switch-to', 'forgot')">Forgot Password?</button>
    </div>

    <!-- Submit -->
    <button
      class="inline-flex items-center justify-center gap-2 w-auto h-[50px] border-none rounded-[14px] px-6 text-base font-bold text-white bg-blue-500 cursor-pointer tracking-[0.01em] shadow-[0_4px_14px_rgba(59,130,246,0.3)] transition-[background,transform,box-shadow,opacity] duration-300 ease-out hover:bg-blue-600 hover:-translate-y-0.5 hover:shadow-[0_6px_20px_rgba(59,130,246,0.4)] active:bg-blue-700 active:translate-y-0 disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed disabled:shadow-none disabled:translate-y-0"
      :disabled="authStore.loading"
    >
      <span v-if="!authStore.loading">Sign In</span>
      <template v-else>
        <span class="spinner"></span>
        <span>Signing In...</span>
      </template>
    </button>
  </form>
</template>

<script setup lang="ts">
import { ref, nextTick } from 'vue'
import { useAuthStore } from '../../../stores/auth'
import { useRouter } from 'vue-router'

const authStore = useAuthStore()
const router = useRouter()

defineEmits<{
  'switch-to': [view: 'login' | 'forgot' | 'email-sent']
}>()

const email = ref('')
const password = ref('')
const remember = ref(false)
const showPassword = ref(false)
const passwordInput = ref<HTMLInputElement | null>(null)

const emailError = ref<string | null>(null)
const passwordError = ref<string | null>(null)
const fieldError = ref<string | null>(null)

function validateEmail(): boolean {
  if (!email.value) {
    emailError.value = 'Email is required'
    return false
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
    emailError.value = 'Please enter a valid email address'
    return false
  }
  emailError.value = null
  return true
}

function validatePassword(): boolean {
  if (!password.value) {
    passwordError.value = 'Password is required'
    return false
  }
  if (password.value.length < 6) {
    passwordError.value = 'Password must be at least 6 characters'
    return false
  }
  passwordError.value = null
  return true
}

function clearFieldError(field: 'email' | 'password') {
  if (field === 'email') emailError.value = null
  else passwordError.value = null
  fieldError.value = null
  authStore.clearError()
}

const togglePassword = async () => {
  showPassword.value = !showPassword.value
  await nextTick()
  if (passwordInput.value) {
    passwordInput.value.focus()
    const len = passwordInput.value.value.length
    try {
      passwordInput.value.setSelectionRange(len, len)
    } catch {
      // ignore
    }
  }
}

const onSubmit = async () => {
  const isEmailValid = validateEmail()
  const isPasswordValid = validatePassword()

  if (!isEmailValid || !isPasswordValid) {
    fieldError.value = 'Please fix the errors above before signing in.'
    return
  }

  authStore.clearError()
  const success = await authStore.login({ email: email.value, password: password.value })

  if (success) {
    router.push('/dashboard')
  }
}
</script>
