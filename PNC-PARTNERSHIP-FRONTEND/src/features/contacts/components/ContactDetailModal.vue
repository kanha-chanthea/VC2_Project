<template>
  <Teleport to="body">
    <Transition name="modal">
      <div v-if="visible" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="$emit('close')"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] animate-in">
          <!-- Header -->
          <div class="shrink-0 rounded-t-2xl px-6 py-5 bg-blue-600">
            <div class="flex items-center justify-between">
              <div>
                <h3 class="text-white font-semibold text-lg">Contact Details</h3>
              </div>
              <button @click="$emit('close')" title="Close"
                class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white transition-all duration-200">
                ✕
              </button>
            </div>
          </div>

          <!-- Body -->
          <div class="flex-1 overflow-y-auto form-body-scroll">
            <div class="p-6 space-y-5" v-if="contact">
              <!-- Name + Priority -->
              <div class="flex items-center justify-between gap-4 pb-5 border-b border-gray-100">
                <div class="min-w-0">
                     <p class="text-xs font-medium text-gray-400 mb-1">Full Name</p>
                  <h3 class="text-xl font-bold text-gray-900 ">{{ contact.full_name }}</h3>
                </div>
                <span v-if="contact.is_primary"
                  class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium rounded-full bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                  <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                  Primary
                </span>
                <span v-else
                  class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium rounded-full bg-slate-50 text-slate-700 ring-1 ring-slate-500/20">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" /></svg>
                  Secondary
                </span>
              </div>

                <p class="text-xs font-medium text-gray-400 mb-1">Email</p>
                <div class="bg-gray-50 rounded-xl p-4">
                  <p class="text-sm font-medium text-gray-800 break-all">{{ contact.email }}</p>
                </div>
                <p class="text-xs font-medium text-gray-400 mb-1">Phone</p>
                <div class="bg-gray-50 rounded-xl p-4">
                  <div v-if="contact.phone?.length" class="space-y-1">
                    <p v-for="(ph, idx) in contact.phone.slice(0, 2)" :key="idx" class="text-sm font-medium text-gray-800 font-mono">{{ ph }}</p>
                    <p v-if="contact.phone.length > 2" class="text-xs text-gray-400 font-medium">+{{ contact.phone.length - 2 }} more</p>
                  </div>
                  <p v-else class="text-sm font-medium text-gray-800">N/A</p>
                </div>

              <!-- Partner -->
              <div>
                <label class="text-xs font-medium text-gray-400 mb-1.5">Partner Organization</label>
                <div class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-800">
                  {{ contact.partner?.partner_name || "N/A" }}
                </div>
              </div>

              <!-- Position -->
              <div>
                <label class="text-xs font-medium text-gray-400 mb-1.5">Position</label>
                <div class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                  <span
                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset transition-all duration-150"
                    :class="getPositionBadgeClass(contact.position)"
                  >
                    {{ contact.position }}
                  </span>
                </div>
              </div>

              <!-- Status -->
              <div>
                <label class="text-xs font-medium text-gray-400 mb-1.5">Status</label>
                <div class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                  <span :class="statusBadgeClass" class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-full">{{ statusLabel }}</span>
                </div>
              </div>

              <!-- Timestamps -->
              <div class="pt-3 border-t border-gray-100">
                <div class="flex items-center justify-between text-xs text-gray-400">
                  <span>Created: {{ formatDate(contact.created_at) }}</span>
                  <span>Updated: {{ formatDate(contact.updated_at) }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer -->
          <div class="shrink-0 bg-white rounded-b-2xl border-t border-gray-200 px-6 py-4">
            <div class="flex items-center justify-end">
              <button type="button" @click="$emit('close')" title="Close"
                class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 transition-all duration-200">
                Close
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { computed } from "vue";
import type { ContactData } from "../../../services/types";

const props = defineProps<{
  visible: boolean;
  contact: ContactData | null;
}>();

defineEmits<{
  (e: "close"): void;
}>();

const positionColors = [
  { bg: 'bg-red-50', text: 'text-red-700', ring: 'ring-red-600/20' },
  { bg: 'bg-blue-50', text: 'text-blue-700', ring: 'ring-blue-600/20' },
  { bg: 'bg-emerald-50', text: 'text-emerald-700', ring: 'ring-emerald-600/20' },
  { bg: 'bg-violet-50', text: 'text-violet-700', ring: 'ring-violet-600/20' },
  { bg: 'bg-orange-50', text: 'text-orange-700', ring: 'ring-orange-600/20' },
  { bg: 'bg-teal-50', text: 'text-teal-700', ring: 'ring-teal-600/20' },
  { bg: 'bg-sky-50', text: 'text-sky-700', ring: 'ring-sky-600/20' },
  { bg: 'bg-rose-50', text: 'text-rose-700', ring: 'ring-rose-600/20' },
  { bg: 'bg-cyan-50', text: 'text-cyan-700', ring: 'ring-cyan-600/20' },
  { bg: 'bg-amber-50', text: 'text-amber-700', ring: 'ring-amber-600/20' },
  { bg: 'bg-indigo-50', text: 'text-indigo-700', ring: 'ring-indigo-600/20' },
  { bg: 'bg-lime-50', text: 'text-lime-700', ring: 'ring-lime-600/20' },
  { bg: 'bg-pink-50', text: 'text-pink-700', ring: 'ring-pink-600/20' },
  { bg: 'bg-yellow-50', text: 'text-yellow-700', ring: 'ring-yellow-600/20' },
  { bg: 'bg-fuchsia-50', text: 'text-fuchsia-700', ring: 'ring-fuchsia-600/20' },
  { bg: 'bg-green-50', text: 'text-green-700', ring: 'ring-green-600/20' },
];

function getPositionColor(position: string) {
  if (!position) return positionColors[0];
  let hash = 0;
  for (let i = 0; i < position.length; i++) {
    hash = position.charCodeAt(i) + ((hash << 5) - hash);
  }
  return positionColors[Math.abs(hash) % positionColors.length];
}

function getPositionBadgeClass(position: string) {
  const c = getPositionColor(position);
  return `${c.bg} ${c.text} ${c.ring}`;
}

const statusLabel = computed(() => {
  if (!props.contact) return "";
  return props.contact.status === "active" ? "Active" : "Inactive";
});

const statusBadgeClass = computed(() => {
  if (!props.contact) return "";
  return props.contact.status === "active"
    ? "bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20"
    : "bg-gray-100 text-gray-600 ring-1 ring-gray-300";
});

function formatDate(dateStr: string): string {
  if (!dateStr) return "N/A";
  try {
    return new Date(dateStr).toLocaleDateString("en-US", {
      year: "numeric", month: "short", day: "numeric",
    });
  } catch {
    return dateStr;
  }
}


</script>

<style scoped>
.modal-enter-active {
    transition: opacity 0.2s ease-out;
}
.modal-leave-active {
    transition: opacity 0.15s ease-in;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-active .animate-in {
    animation: modalSlideIn 0.25s ease-out;
}
.modal-leave-active .animate-in {
    animation: modalSlideOut 0.15s ease-in;
}

@keyframes modalSlideIn {
    from {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
    to {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
}

@keyframes modalSlideOut {
    from {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
    to {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
}
</style>
