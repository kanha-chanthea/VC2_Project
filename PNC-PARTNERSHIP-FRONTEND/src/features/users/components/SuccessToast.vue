<template>
    <Teleport to="body">
        <Transition name="toast-slide">
            <div v-if="show"
                class="fixed bottom-6 right-6 z-[120] bg-white rounded-xl shadow-xl border border-gray-100 p-4 flex items-center gap-3">
                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center">
                    <span class="text-green-600">✅</span>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ message }}</p>
                </div>
                <button @click="$emit('close')" class="ml-2 text-gray-400 hover:text-gray-600 transition-colors">
                    ✕
                </button>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup lang="ts">
defineProps<{
    show: boolean
    message: string
}>();

defineEmits<{
    close: []
}>();
</script>

<style scoped>
.toast-slide-enter-active {
    transition: all 0.3s ease-out;
}
.toast-slide-leave-active {
    transition: all 0.2s ease-in;
}
.toast-slide-enter-from {
    transform: translateX(100%);
    opacity: 0;
}
.toast-slide-leave-to {
    transform: translateX(100%);
    opacity: 0;
}
</style>
