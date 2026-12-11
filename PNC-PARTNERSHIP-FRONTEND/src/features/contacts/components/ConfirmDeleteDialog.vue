<script setup lang="ts">
import type { ContactData } from "../../../services/types";

const props = defineProps<{
  visible: boolean;
  contact: ContactData | null;
}>();

const emit = defineEmits<{
  (e: "close"): void;
  (e: "confirm"): void;
}>();

function handleBackdropClick(e: MouseEvent) {
  if ((e.target as HTMLElement).classList.contains("modal-backdrop")) {
    emit("close");
  }
}

function handleKeydown(e: KeyboardEvent) {
  if (e.key === "Escape") emit("close");
}
</script>

<template>
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

  <Teleport to="body">
    <transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      leave-active-class="transition duration-150 ease-in"
      leave-to-class="opacity-0"
    >
      <div
        v-if="visible && contact"
        class="modal-backdrop fixed inset-0 z-50 flex items-start sm:items-center justify-center bg-black/50 backdrop-blur-sm p-4 pt-20 sm:pt-4"
        @click="handleBackdropClick"
        @keydown="handleKeydown"
        tabindex="-1"
      >
        <transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="opacity-0 scale-95 translate-y-4"
          leave-active-class="transition duration-150 ease-in"
          leave-to-class="opacity-0 scale-95 translate-y-4"
        >
          <div
            v-if="visible && contact"
            class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden"
          >
            <!-- Warning icon area -->
            <div class="px-6 pt-8 pb-4 text-center">
              <div class="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-5">
                                            <span class="material-symbols-outlined">delete</span>

              </div>
              <h2 class="text-xl font-bold text-gray-900">Delete Contact</h2>
              <p class="text-sm text-gray-500 mb-2 leading-relaxed">
                Are you sure you want to delete
                <span class="font-medium text-gray-700">{{ contact.full_name }}</span>?
              </p>
            </div>

            <!-- Action buttons -->
            <div class="flex items-center justify-center gap-3 px-6 pb-6">
              <button
                @click="emit('close')"
                class=" px-4 py-3 text-sm font-semibold text-gray-600 bg-white border-2 border-gray-200 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all duration-150"
              >
                Cancel
              </button>
              <button
                @click="emit('confirm')"
                class=" px-4 py-3 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700 transition-all duration-150 inline-flex items-center justify-center gap-2 shadow-sm shadow-red-200 hover:shadow-md hover:shadow-red-300"
              >
                Delete 
              </button>
            </div>
          </div>
        </transition>
      </div>
    </transition>
  </Teleport>
</template>
