<template>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <Teleport to="body">
        <Transition name="modal-fade">
            <div v-if="show" class="fixed inset-0 z-[110] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="$emit('close')"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm animate-in p-6">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto bg-red-50 rounded-full flex items-center justify-center mb-4">
                            <span class="material-symbols-outlined">delete</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Delete User</h3>
                        <p class="text-sm text-gray-500 mb-2">
                            Are you sure you want to delete
                            <span class="font-medium text-gray-700">{{ userName }}</span>?
                        </p>
                        <div class="flex items-center justify-center gap-3">
                            <button @click="$emit('close')"
                                class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all duration-200">
                                Cancel
                            </button>
                            <button @click="$emit('confirm')"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-red-600 to-red-700 rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500/40 transition-all duration-200 shadow-md hover:shadow-lg active:scale-[0.98]">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup lang="ts">
defineProps<{
    show: boolean
    userName: string
}>();

defineEmits<{
    close: []
    confirm: []
}>();
</script>

<style scoped>
.modal-fade-enter-active {
    transition: opacity 0.2s ease-out;
}
.modal-fade-leave-active {
    transition: opacity 0.15s ease-in;
}
.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

.animate-in {
    animation: deleteSlideIn 0.25s ease-out;
}

@keyframes deleteSlideIn {
    from {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
    to {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
}
</style>
