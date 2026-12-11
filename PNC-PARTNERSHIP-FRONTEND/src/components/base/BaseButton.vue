<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="buttonClasses"
    v-bind="$attrs"
    @click="$emit('click', $event)"
  >
    <span v-if="loading" class="spinner mr-2" />
    <slot />
  </button>
</template>

<script setup lang="ts">
import { computed } from "vue";

interface Props {
  type?: "button" | "submit" | "reset";
  variant?: "primary" | "secondary" | "danger" | "ghost" | "success" | "warning";
  size?: "sm" | "md" | "lg";
  disabled?: boolean;
  loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  type: "button",
  variant: "primary",
  size: "md",
  disabled: false,
  loading: false,
});

defineEmits<{ click: [e: MouseEvent] }>();

const variantClasses: Record<string, string> = {
  primary: "bg-primary text-white hover:bg-primary-hover active:bg-primary-active shadow-sm",
  secondary: "bg-gray-100 text-gray-700 hover:bg-gray-200 active:bg-gray-300 border border-gray-300",
  danger: "bg-danger text-white hover:bg-red-500 active:bg-red-600 shadow-sm",
  ghost: "bg-transparent text-gray-600 hover:bg-gray-100 active:bg-gray-200",
  success: "bg-success text-white hover:bg-emerald-500 active:bg-emerald-600 shadow-sm",
  warning: "bg-warning text-white hover:bg-amber-500 active:bg-amber-600 shadow-sm",
};

const sizeClasses: Record<string, string> = {
  sm: "px-3 py-1.5 text-xs rounded-lg",
  md: "px-4 py-2 text-sm rounded-xl",
  lg: "px-6 py-3 text-base rounded-xl",
};

const buttonClasses = computed(() => {
  const base = "inline-flex items-center justify-center font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary/30 disabled:opacity-50 disabled:cursor-not-allowed select-none";
  return `${base} ${variantClasses[props.variant] || variantClasses.primary} ${sizeClasses[props.size] || sizeClasses.md}`;
});
</script>
