<template>
  <Transition name="modal-fade">
    <div
      v-if="visible"
      class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
      @click.self="$emit('close')"
    >
      <Transition name="modal-scale">
        <div v-if="visible" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden" @click.stop>
          <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">Activity Details</h3>
            <button @click="$emit('close')" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div v-if="activity" class="px-6 py-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Partner</p>
                <p class="text-sm font-medium text-slate-800 mt-1">{{ getPartnerName(activity) }}</p>
              </div>
              <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Activity Types</p>
                <div class="flex flex-wrap gap-1.5 mt-1.5">
                  <span
                    v-for="type in activity.activity_type"
                    :key="type"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold"
                    :class="typeBadgeClass(type)"
                  >
                    {{ type }}
                  </span>
                </div>
              </div>
              <div>
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Location</p>
                <p class="text-sm font-medium text-slate-800 mt-1">{{ activity.location }}</p>
              </div>
              <div class="col-span-2">
                <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Description</p>
                <div class="text-sm text-slate-600 mt-1 [&_p]:my-0 [&_p]:leading-relaxed [&_span]:inline" v-html="activity.description || 'N/A'"></div>
              </div>
            </div>
          </div>
          <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
            <button @click="$emit('close')"
              class="px-5 py-2.5 text-sm font-medium rounded-xl bg-red-600 text-white hover:bg-red-700 shadow-sm transition-all">
              Close
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import type { ActivityData } from '../api/activity.api'
import { usePartnerStore } from '../../partners/store'

const props = defineProps<{
  visible: boolean
  activity: ActivityData | null
}>()

defineEmits<{
  close: []
}>()

const partnerStore = usePartnerStore()

function getPartnerName(a: ActivityData): string {
  if (a.partner?.partner_name) return a.partner.partner_name
  const found = partnerStore.partners.find(p => p.dbId === a.partner_id)
  return found?.name || `Partner #${a.partner_id}`
}

function typeBadgeClass(type: string): string {
  switch (type) {
    // Workshop group (amber)
    case 'Workshop':
    case 'External Workshop':
    case 'Bootcamp':
      return 'bg-amber-50 text-amber-700'
    // Meeting group (purple)
    case 'Meeting':
    case 'Mentorship Session':
    case 'Networking Event':
    case 'Alumni Sharing Session':
      return 'bg-purple-50 text-purple-700'
    // Visit group (emerald)
    case 'Company Visit':
    case 'Donor Visit':
      return 'bg-emerald-50 text-emerald-700'
    // Career group (blue)
    case 'Career Talk':
    case 'Career Fair':
    case 'Mock Interview':
    case 'Recruitment Event':
    case 'Job Placement Support':
      return 'bg-blue-50 text-blue-700'
    // Training group (indigo)
    case 'Technical Training':
    case 'Internship':
      return 'bg-indigo-50 text-indigo-700'
    // Education group (orange)
    case 'Scholarship Award':
    case 'Student Competition/Hackathon':
    case 'Graduation Event':
      return 'bg-orange-50 text-orange-700'
    // Project group (teal)
    case 'Industry Project':
    case 'Proposal Development':
      return 'bg-teal-50 text-teal-700'
    // Social group (rose)
    case 'CSR Activity':
    case 'Volunteer Activity':
      return 'bg-rose-50 text-rose-700'
    default:
      return 'bg-slate-50 text-slate-700'
  }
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
