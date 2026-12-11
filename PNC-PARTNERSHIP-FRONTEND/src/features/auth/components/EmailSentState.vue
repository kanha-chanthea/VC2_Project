<template>
  <div class="flex flex-col items-center text-center py-2">
    <div class="mb-5 animate-pop-in">
      <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-20 h-20">
        <circle cx="40" cy="40" r="38" stroke="#3B82F6" stroke-width="2.5" fill="rgba(59, 130, 246, 0.06)" />
        <path d="M24 34l16 10 16-10" stroke="#3B82F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
        <rect x="22" y="30" width="36" height="24" rx="4" stroke="#3B82F6" stroke-width="2.5" stroke-linecap="round" />
        <circle cx="56" cy="56" r="14" fill="#3B82F6" />
        <path d="M51 56l3.5 3.5L61 53" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </div>

    <h2 class="m-0 mb-[10px] text-2xl font-bold text-primary-text tracking-[-0.03em]">Check Your Email</h2>
    <p class="m-0 mb-[6px] text-sm text-gray-500 leading-[1.6]">
      We've sent a password reset link to
      <strong class="text-primary-text font-semibold break-all">{{ email }}</strong>.
    </p>
    <p class="m-0 mb-7 text-xs text-gray-400 leading-[1.5]">
      Please check your inbox and follow the instructions to reset your password.
    </p>

    <button class="inline-flex items-center gap-1.5 text-sm text-blue-500 font-semibold bg-none border-none px-4 py-2.5 rounded-xl cursor-pointer transition-colors duration-200 hover:text-blue-600 hover:bg-blue-50" @click="$emit('back-to-login')">
      <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
        <path d="M12 4l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
      Back to Login
    </button>
  </div>
</template>

<script setup lang="ts">
defineProps<{
  email: string
}>()

defineEmits<{
  'back-to-login': []
}>()
</script>
