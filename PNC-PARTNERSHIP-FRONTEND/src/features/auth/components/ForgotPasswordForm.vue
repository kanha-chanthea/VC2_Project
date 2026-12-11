<template>
  <form class="flex flex-col gap-4" @submit.prevent="onSubmit" novalidate>
    <div class="flex flex-col">
      <label class="text-sm mb-[6px] font-semibold text-primary-text" for="forgot-email">Organization Email</label>
      <div class="relative flex items-center group">
        <span class="absolute left-4 w-5 h-5 text-gray-400 inline-flex items-center justify-center pointer-events-none transition-colors duration-200 group-focus-within:text-blue-500" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 5h16c1.1 0 2 .9 2 2v10c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V7c0-1.1.9-2 2-2z" />
            <path d="M4 7l8 5 8-5" />
          </svg>
        </span>
        <input
          id="forgot-email"
          class="w-full h-[55px] pl-12 pr-4 border border-border rounded-[14px] text-sm text-primary-text bg-white outline-none transition-[border-color,box-shadow] duration-200 placeholder:text-gray-400 placeholder:font-normal hover:border-[#93C5FD] focus:border-primary focus:shadow-[0_0_0_4px_rgba(59,130,246,0.15)]"
          :class="{ '!border-red-500/40 !shadow-[0_0_0_4px_rgba(239,68,68,0.1)]': emailError }"
          type="email"
          v-model="email"
          placeholder="Enter your email"
          required
          autocomplete="username"
          @input="emailError = null"
        />
      </div>
      <p v-if="emailError" class="mt-[5px] ml-[2px] text-xs font-medium text-danger">{{ emailError }}</p>
    </div>

    <button
      class="inline-flex items-center justify-center gap-2 w-full h-[50px] border-none rounded-[14px] px-6 text-base font-bold text-white bg-blue-500 cursor-pointer tracking-[0.01em] shadow-[0_4px_14px_rgba(59,130,246,0.3)] transition-[background,transform,box-shadow,opacity] duration-300 ease-out hover:bg-blue-600 hover:-translate-y-0.5 hover:shadow-[0_6px_20px_rgba(59,130,246,0.4)] active:bg-blue-700 active:translate-y-0 disabled:bg-gray-100 disabled:text-gray-400 disabled:cursor-not-allowed disabled:shadow-none disabled:translate-y-0"
      :disabled="loading"
    >
      <span v-if="!loading">Send Reset Link</span>
      <template v-else>
        <span class="spinner"></span>
        <span>Sending...</span>
      </template>
    </button>

    <div class="flex justify-center mt-1">
      <button type="button" class="inline-flex items-center gap-1.5 text-sm text-blue-500 font-semibold bg-none border-none px-4 py-2.5 rounded-xl cursor-pointer transition-colors duration-200 hover:text-blue-600 hover:bg-blue-50" @click="$emit('switch-to', 'login')">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
          <path d="M12 4l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Return to Login
      </button>
    </div>
  </form>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { forgotPassword } from '../service'

const emit = defineEmits<{
  'switch-to': [view: 'login' | 'forgot' | 'email-sent']
  'email-sent': [email: string]
}>()

const email = ref('')
const loading = ref(false)
const emailError = ref<string | null>(null)

const onSubmit = async () => {
  if (!email.value) {
    emailError.value = 'Email is required'
    return
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
    emailError.value = 'Please enter a valid email address'
    return
  }

  loading.value = true
  emailError.value = null

  try {
    await forgotPassword(email.value)
    emit('email-sent', email.value)
  } catch {
    // Silently ignore errors — user stays on the form with no alert shown
  } finally {
    loading.value = false
  }
}
</script>
