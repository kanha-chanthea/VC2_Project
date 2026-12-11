<template>
  <Transition name="modal-fade">
    <div
      v-if="visible"
      class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
      @click.self="$emit('close')"
    >
      <Transition name="modal-scale">
        <div v-if="visible" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden" @click.stop>
          <div class="px-6 pt-8 pb-6 text-center">
            <p class="text-sm text-slate-600">
              Are you sure you want to delete this action?
            </p>
          </div>
          <div class="flex items-center justify-end gap-3 px-6 pb-6 pt-4 border-t border-slate-100">
            <button @click="$emit('close')"
              class="px-5 py-2.5 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-all">
              Cancel
            </button>
            <button @click="$emit('confirm')"
              class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-xl hover:bg-red-700 shadow-sm shadow-red-200 transition-all inline-flex items-center gap-2">
              Delete
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import type { ActivityData } from '../api/activity.api'

defineProps<{
  visible: boolean
  activity: ActivityData | null
}>()

defineEmits<{
  close: []
  confirm: []
}>()
</script>

<style scoped>
.modal-fade-enter-active { transition: opacity 0.2s ease; }
.modal-fade-leave-active { transition: opacity 0.15s ease; }
.modal-fade-enter-from, .modal-fade-leave-to { opacity: 0; }
.modal-scale-enter-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.modal-scale-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.modal-scale-enter-from { opacity: 0; transform: scale(0.95) translateY(8px); }
.modal-scale-leave-to { opacity: 0; transform: scale(0.95) translateY(8px); }
</style>
