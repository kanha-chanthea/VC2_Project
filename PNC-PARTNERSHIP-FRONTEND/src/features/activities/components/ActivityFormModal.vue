<template>
  <Transition name="modal-fade">
    <div
      v-if="visible"
      class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
      @click.self="$emit('close')"
    >
      <Transition name="modal-scale">
        <div v-if="visible" class="bg-white rounded-2xl shadow-2xl w-full max-w-xl overflow-hidden" @click.stop>
          <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">{{ editing ? 'Edit Activity' : 'Add New Activity' }}</h3>
            <button @click="$emit('close')" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <form @submit.prevent="handleSubmit" class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <!-- Activity Type (Multi-select Checkboxes) -->
              <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Activity Types <span class="text-red-400">*</span></label>
                <div
                  :class="['border rounded-xl p-3 transition-all', errors.activity_type ? 'border-red-300 bg-red-50/50' : 'border-slate-200']"
                >
                  <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-4 gap-y-1.5 max-h-48 overflow-y-auto pr-1">
                    <label
                      v-for="t in typeOptions"
                      :key="t"
                      class="flex items-center gap-2.5 py-1.5 px-2 rounded-lg cursor-pointer hover:bg-slate-50 transition-colors"
                      :class="{ 'text-slate-900': form.activity_type.includes(t), 'text-slate-600': !form.activity_type.includes(t) }"
                    >
                      <input
                        type="checkbox"
                        :value="t"
                        :checked="form.activity_type.includes(t)"
                        @change="toggleType(t)"
                        class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500/30 cursor-pointer"
                      />
                      <span class="text-sm">{{ t }}</span>
                    </label>
                  </div>
                  <div v-if="form.activity_type.length === 0" class="text-xs text-slate-400 mt-1.5 px-2">
                    Select at least one activity type
                  </div>
                </div>
                <p v-if="errors.activity_type" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                  <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                  {{ errors.activity_type }}
                </p>
              </div>
              <!-- Title -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Title <span class="text-red-400">*</span></label>
                <input v-model="form.title"
                  :class="['w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 transition-all', errors.title ? 'border-red-300 bg-red-50/50 focus:border-red-400 focus:ring-red-500/30' : 'border-slate-200 focus:border-blue-300 focus:ring-blue-500/30']"
                  placeholder="e.g. Workshop on Digital Skills"
                />
                <p v-if="errors.title" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                  <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                  {{ errors.title }}
                </p>
              </div>
              <!-- Location -->
              <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Location <span class="text-red-400">*</span></label>
                <input v-model="form.location"
                  :class="['w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 transition-all', errors.location ? 'border-red-300 bg-red-50/50 focus:border-red-400 focus:ring-red-500/30' : 'border-slate-200 focus:border-blue-300 focus:ring-blue-500/30']"
                  placeholder="e.g. Phnom Penh"
                />
                <p v-if="errors.location" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                  <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                  {{ errors.location }}
                </p>
              </div>
              <!-- Description -->
              <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Description</label>
                <RichTextEditor v-model="form.description" />
              </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
              <button type="button" @click="$emit('close')"
                class="px-5 py-2.5 text-sm font-medium rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition-all">
                Cancel
              </button>
              <button type="submit" :disabled="saving"
                class="px-5 py-2.5 text-sm font-medium rounded-xl bg-blue-600 text-white hover:bg-blue-700 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center gap-2 transition-all">
                <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                {{ editing ? 'Update' : 'Create' }}
              </button>
            </div>
          </form>
        </div>
      </Transition>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { reactive, watch } from 'vue'
import type { ActivityData } from '../api/activity.api'
import type { Partner } from '../../partners/data/partners'
import RichTextEditor from '../../../components/ui/RichTextEditor.vue'

const props = defineProps<{
  visible: boolean
  editing: boolean
  activity: ActivityData | null
  partners: Partner[]
  typeOptions: string[]
  saving: boolean
  preSelectedPartnerId?: number | null
}>()

const emit = defineEmits<{
  close: []
  save: [payload: Record<string, any>]
}>()

const form = reactive({
  title: '',
  description: '',
  activity_type: [] as string[],
  partner_id: null as number | null,
  location: '',
  activity_date: '',
})

const errors = reactive<Record<string, string>>({})

function toggleType(t: string) {
  const idx = form.activity_type.indexOf(t)
  if (idx === -1) {
    form.activity_type.push(t)
  } else {
    form.activity_type.splice(idx, 1)
  }
}

watch(() => props.visible, (val) => {
  if (val) {
    if (props.activity) {
      form.title = props.activity.title || ''
      form.description = props.activity.description || ''
      form.activity_type = [...(Array.isArray(props.activity.activity_type) ? props.activity.activity_type : [])]
      form.partner_id = props.activity.partner_id
      form.location = props.activity.location
      form.activity_date = props.activity.activity_date || ''
    } else if (props.preSelectedPartnerId) {
      form.title = ''
      form.description = ''
      form.activity_type = []
      form.partner_id = props.preSelectedPartnerId
      form.location = ''
      form.activity_date = ''
    } else {
      form.title = ''
      form.description = ''
      form.activity_type = []
      form.partner_id = null
      form.location = ''
    }
    Object.keys(errors).forEach(k => delete errors[k])
  }
})

function validate(): boolean {
  Object.keys(errors).forEach(k => delete errors[k])
  let valid = true

  if (form.activity_type.length === 0) {
    errors.activity_type = 'Please select at least one activity type.'
    valid = false
  }

  if (!form.title.trim()) {
    errors.title = 'Title is required.'
    valid = false
  } else if (form.title.trim().length < 3) {
    errors.title = 'Title must be at least 3 characters.'
    valid = false
  }

  if (!form.location.trim()) {
    errors.location = 'Location is required.'
    valid = false
  } else if (form.location.trim().length < 2) {
    errors.location = 'Location must be at least 2 characters.'
    valid = false
  }

  return valid
}

function handleSubmit() {
  if (!validate()) return
  emit('save', {
    title: form.title.trim(),
    partner_id: form.partner_id,
    activity_type: form.activity_type,
    location: form.location,
    description: form.description || null,
    activity_date: form.activity_date || new Date().toISOString().split('T')[0],
    start_time: new Date().toISOString(),
  })
}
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
