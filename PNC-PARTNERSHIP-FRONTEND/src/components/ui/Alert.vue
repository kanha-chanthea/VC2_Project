<template>
  <Transition name="fade">
    <div
      v-if="visible"
      :class="alertClasses"
      role="alert"
    >
      <div class="flex items-start gap-3">
        <span class="flex-shrink-0 mt-0.5" v-html="icon"></span>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium" v-if="title">{{ title }}</p>
          <p class="text-sm" :class="title ? 'mt-1' : ''"><slot /></p>
        </div>
        <button
          v-if="dismissible"
          @click="visible = false"
          class="flex-shrink-0 p-1 rounded-lg hover:bg-black/5 transition-colors"
          aria-label="Dismiss"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { ref, computed } from "vue";

interface Props {
  type?: "info" | "success" | "warning" | "error";
  title?: string;
  dismissible?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  type: "info",
  dismissible: true,
});

const visible = ref(true);

const icons: Record<string, string> = {
  info: '<svg class="w-5 h-5 text-info" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
  success: '<svg class="w-5 h-5 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
  warning: '<svg class="w-5 h-5 text-warning" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>',
  error: '<svg class="w-5 h-5 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
};

const bgClasses: Record<string, string> = {
  info: "bg-blue-50 border border-blue-200 text-blue-800",
  success: "bg-emerald-50 border border-emerald-200 text-emerald-800",
  warning: "bg-amber-50 border border-amber-200 text-amber-800",
  error: "bg-red-50 border border-red-200 text-red-800",
};

const icon = computed(() => icons[props.type]);
const alertClasses = computed(() => `p-4 rounded-xl ${bgClasses[props.type]}`);
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
