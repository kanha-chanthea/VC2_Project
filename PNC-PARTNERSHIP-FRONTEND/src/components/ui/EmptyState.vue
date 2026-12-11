<template>
  <div class="py-12 text-center">
    <div
      class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-slate-50 to-blue-50 border border-slate-200/70 shadow-sm"
      aria-hidden="true"
    >
      <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
      </svg>
    </div>

    <p class="text-slate-700 font-medium">{{ title }}</p>
    <p v-if="description" class="mt-2 text-sm text-slate-400 max-w-xs mx-auto leading-relaxed">
      {{ description }}
    </p>

    <button
      v-if="actionLabel"
      type="button"
      class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all shadow-sm"
      @click="$emit('action')"
    >
      {{ actionLabel }}
    </button>
  </div>
</template>

<script setup lang="ts">
withDefaults(defineProps<{
  title?: string;
  description?: string;
  actionLabel?: string;
}>(), {
  title: 'No results found.',
  description: '',
  actionLabel: '',
});

defineEmits<{
  action: [];
}>();
</script>
