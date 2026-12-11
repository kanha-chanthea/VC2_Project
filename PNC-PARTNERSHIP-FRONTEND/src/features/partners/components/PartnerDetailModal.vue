<template>
  <Teleport to="body">
    <Transition name="modal-fade">
      <div
        v-if="visible"
        class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
        @click="handleBackdropClick"
        @keydown="handleKeydown"
        tabindex="-1"
      >
        <Transition name="modal-scale">
            <div
              v-if="visible"
              class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] mx-4 sm:mx-0 flex flex-col overflow-hidden"
            >
              <!-- Sticky Header -->
              <div class="sticky top-0 z-10 bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl px-6 py-5 shrink-0">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-lg font-bold text-white">Partner Details</h2>
                </div>
                <button @click="$emit('close')" class="p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all" aria-label="Close">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
              </div>
            </div>

            <div class="modal-scroll-area px-6 py-5 space-y-5" v-if="partner">
              <!-- Avatar + Name Header -->
              <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white text-lg font-bold shrink-0 shadow-sm overflow-hidden">
                  <img v-if="!brokenImage && partner.avatarUrl" :src="partner.avatarUrl" :alt="partner.name" class="w-full h-full object-cover" @error="onImgError" />
                  <span v-else>{{ initials }}</span>
                </div>
                <div>
                  <h3 class="text-lg font-semibold text-gray-900">{{ partner.name }}</h3>

                </div>
                <div class="ml-auto">
                  <span :class="statusBadgeClass" class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-full">{{ partner.status }}</span>
                </div>
              </div>

              <!-- Organization Info -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                  Organization
                </h4>
                <div class="grid grid-cols-2 gap-3">
                  <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400  tracking-wider mb-1">Sector</p>
                    <p class="text-sm font-semibold text-gray-800">{{ partner.sector || "N/A" }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400  tracking-wider mb-1">Industry</p>
                    <p class="text-sm font-semibold text-gray-800">{{ partner.industry || "N/A" }}</p>
                  </div>
                  <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400  tracking-wider mb-1">Partnership Type</p>
                    <p class="text-sm font-semibold text-gray-800">{{ partner.partnership_type || "N/A" }}</p>
                  </div>
                </div>
              </div>

              <!-- Contact Info -->
              <div>
                <h4 class="text-xs font-bold  tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                  Contact
                </h4>
                <div class="grid grid-cols-2 gap-3">
                  <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400  tracking-wider mb-1">Email</p>
                    <a v-if="partner.email" :href="'mailto:' + partner.email" class="text-sm font-semibold text-blue-600 hover:text-blue-800 hover:underline truncate block">{{ partner.email }}</a>
                    <p v-else class="text-sm font-semibold text-gray-800">N/A</p>
                  </div>
                  <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400  tracking-wider mb-1">Phone</p>
                    <p class="text-sm font-semibold text-gray-800">{{ partner.phone || "N/A" }}</p>
                  </div>
                  <div class="col-span-2 bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                    <p class="text-xs font-medium text-gray-400  tracking-wider mb-1">Website</p>
                    <p class="text-sm font-semibold text-gray-800 truncate">
                      <a v-if="partner.website" :href="partner.website" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">{{ partner.website }}</a>
                      <span v-else>N/A</span>
                    </p>
                  </div>
                </div>
              </div>

              <!-- Dates -->
              <div>
                <h4 class="text-xs font-bold  tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                  </svg>
                  Partnership Timeline
                </h4>
                <div class="grid grid-cols-2 gap-3">
                  <div class="bg-emerald-50/60 rounded-xl p-3.5 border border-emerald-100/60">
                    <p class="text-xs font-medium text-emerald-600 tracking-wider mb-1">Start Date</p>
                    <p class="text-sm font-semibold text-gray-800">{{ partner.start_date ? formatDate(partner.start_date) : "N/A" }}</p>
                  </div>
                  <div class="bg-amber-50/60 rounded-xl p-3.5 border border-amber-100/60">
                    <p class="text-xs font-medium text-amber-600  tracking-wider mb-1">End Date</p>
                    <p class="text-sm font-semibold text-gray-800">{{ partner.end_date ? formatDate(partner.end_date) : "N/A" }}</p>
                  </div>
                </div>
              </div>

              <!-- Address -->
              <div>
                <h4 class="text-xs font-bold  tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                  </svg>
                  Address
                </h4>
                <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                  <p class="text-sm font-semibold text-gray-800">{{ partner.address || "N/A" }}</p>
                </div>
              </div>

              <!-- Description -->
              <div>
                <h4 class="text-xs font-bold  tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75h6.75m-6.75 3h6.75M4.5 5.25A2.25 2.25 0 016.75 3h10.5a2.25 2.25 0 012.25 2.25v13.5A2.25 2.25 0 0117.25 21H6.75a2.25 2.25 0 01-2.25-2.25V5.25z" />
                  </svg>
                  Description
                </h4>
                <div class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                  <p class="text-sm font-semibold text-gray-800 whitespace-pre-line">{{ partner.description || "N/A" }}</p>
                </div>
              </div>

              <!-- Activities -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                  </svg>
                  Activities
                  <span class="ml-1 text-xs font-semibold text-slate-400">({{ partnerActivities.length }})</span>
                </h4>
                <div v-if="partnerActivities.length === 0" class="bg-gray-50 rounded-xl p-3.5 border border-gray-100">
                  <p class="text-sm text-slate-500 text-center py-4">No activities for this partner yet.</p>
                </div>
                <div v-else class="space-y-3">
                  <div
                    v-for="act in partnerActivities"
                    :key="act.id"
                    class="bg-gray-50 rounded-xl p-4 border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all"
                  >
                    <div class="flex items-start gap-3">
                      <div class="w-9 h-9 rounded-lg bg-white border border-gray-200 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                      </div>
                      <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                          <span
                            v-for="t in act.activity_type.slice(0, 3)"
                            :key="t"
                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold"
                            :class="typeBadgeClass(t)"
                          >
                            {{ t }}
                          </span>
                          <span v-if="act.activity_type.length > 3" class="text-xs text-slate-400">+{{ act.activity_type.length - 3 }} more</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1.5">{{ act.description || 'No description' }}</p>
                        <div class="flex items-center gap-3 mt-1.5 text-xs text-slate-400">
                          <span class="inline-flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            {{ act.location }}
                          </span>
                          <span class="text-slate-300">|</span>
                          <span>{{ formatDate(act.activity_date) }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { computed, ref, watch } from "vue";
import { useActivityStore } from "../../activities/store";
import type { Partner } from "../data/partners";

const props = defineProps<{
  visible: boolean;
  partner: Partner | null;
}>();

const emit = defineEmits<{
  (e: "close"): void;
}>();

const brokenImage = ref(false);
const onImgError = () => { brokenImage.value = true; };
const activityStore = useActivityStore();

const partnerActivities = computed(() => {
  if (!props.partner) return []
  return activityStore.activities.filter(a => a.partner_id === props.partner!.dbId)
})

// Reset broken image state when partner changes
watch(() => props.partner, () => {
  brokenImage.value = false;
});

const initials = computed(() => {
  if (!props.partner) return "";
  return props.partner.name
    .split(" ")
    .map((n) => n[0])
    .join("")
    .toUpperCase()
    .slice(0, 2);
});

const statusBadgeClass = computed(() => {
  if (!props.partner) return "";
  const map: Record<string, string> = {
    Active: "bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20",
    Inactive: "bg-slate-50 text-slate-600 ring-1 ring-slate-500/20",
    Expiring: "bg-amber-50 text-amber-700 ring-1 ring-amber-600/20",
    Expired: "bg-red-50 text-red-700 ring-1 ring-red-600/20",
  };
  return map[props.partner.status] || "bg-gray-100 text-gray-600 ring-1 ring-gray-300";
});

function formatDate(dateStr: string | null | undefined): string {
  if (!dateStr) return '—'
  const date = new Date(dateStr + (dateStr.includes('T') ? '' : 'T00:00:00'));
  return date.toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" });
}

function typeBadgeClass(type: string): string {
  switch (type) {
    case 'Workshop':
    case 'External Workshop':
    case 'Bootcamp':
      return 'bg-amber-50 text-amber-700'
    case 'Meeting':
    case 'Mentorship Session':
    case 'Networking Event':
    case 'Alumni Sharing Session':
      return 'bg-purple-50 text-purple-700'
    case 'Company Visit':
    case 'Donor Visit':
      return 'bg-emerald-50 text-emerald-700'
    case 'Career Talk':
    case 'Career Fair':
    case 'Mock Interview':
    case 'Recruitment Event':
    case 'Job Placement Support':
      return 'bg-blue-50 text-blue-700'
    case 'Technical Training':
    case 'Internship':
      return 'bg-indigo-50 text-indigo-700'
    case 'Scholarship Award':
    case 'Student Competition/Hackathon':
    case 'Graduation Event':
      return 'bg-orange-50 text-orange-700'
    case 'Industry Project':
    case 'Proposal Development':
      return 'bg-teal-50 text-teal-700'
    case 'CSR Activity':
    case 'Volunteer Activity':
      return 'bg-rose-50 text-rose-700'
    default:
      return 'bg-slate-50 text-slate-700'
  }
}

function handleBackdropClick(e: MouseEvent): void {
  if ((e.target as HTMLElement).classList.contains("modal-backdrop")) emit("close");
}

function handleKeydown(e: KeyboardEvent): void {
  if (e.key === "Escape") emit("close");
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

.modal-scroll-area {
  overflow-y: auto;
  flex: 1;
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 transparent;
}

.modal-scroll-area::-webkit-scrollbar {
  width: 6px;
}

.modal-scroll-area::-webkit-scrollbar-track {
  background: transparent;
}

.modal-scroll-area::-webkit-scrollbar-thumb {
  background-color: #cbd5e1;
  border-radius: 3px;
  transition: background-color 0.2s;
}

.modal-scroll-area::-webkit-scrollbar-thumb:hover {
  background-color: #94a3b8;
}
</style>
