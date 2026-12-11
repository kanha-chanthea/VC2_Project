<template>
  <Teleport to="body">
    <Transition name="modal-fade">
      <div v-if="visible"
        class="modal-backdrop fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
        @mousedown="handleBackdropClick" @keydown="handleKeydown" tabindex="-1">
        <Transition name="modal-scale">
          <div v-if="visible"
            class="relative w-full max-w-2xl max-h-[90vh] bg-white rounded-2xl shadow-2xl flex flex-col mx-4 sm:mx-0"
            @mousedown.stop>
            <!-- Header with gradient -->
            <div class="shrink-0 bg-gradient-to-r from-blue-600 to-blue-700 rounded-t-2xl px-6 py-5">
              <div class="flex items-center justify-between">
                <div>
                  <h2 class="text-lg font-bold text-white">Agreement Details</h2>
                </div>
                <button @click="$emit('close')"
                  class="p-2 rounded-lg text-blue-100 hover:text-white hover:bg-white/10 transition-all focus:outline-none focus:ring-2 focus:ring-white/30"
                  aria-label="Close details">
                  <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Body -->
            <div v-if="agreement" class="flex-1 overflow-y-auto form-body-scroll px-6 py-5 space-y-6">
              <!-- Section: Title -->
              <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                  stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                Agreement Title
              </h4>
              <div class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                <p v-if="agreement" class="text-sm font-semibold text-slate-800 mt-0.5">{{ agreement.title }}</p>
              </div>
              <!-- Section: Timeline -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                  Timeline
                </h4>
                <div class="grid grid-cols-2 gap-3">
                  <div class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                    <p class="text-xs font-medium text-slate-500">Start Date</p>
                    <p class="text-sm font-semibold text-slate-800 mt-0.5">{{ formatDate(agreement.startDate) }}</p>
                  </div>
                  <div class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                    <p class="text-xs font-medium text-slate-500">End Date</p>
                    <p class="text-sm font-semibold text-slate-800 mt-0.5">{{ formatDate(agreement.endDate) }}</p>
                  </div>
                </div>
              </div>

              <!-- Section: Parties -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                  </svg>
                  Parties
                </h4>
                <div class="grid grid-cols-1 gap-3">
                  <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                    <p class="text-xs font-medium text-slate-500 mb-1.5">Partner</p>
                    <div class="flex items-center gap-2.5">
                      <div
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-xs font-bold text-blue-700 shrink-0">
                        {{ agreement.partnerName.charAt(0) }}
                      </div>
                      <p class="text-sm font-semibold text-slate-800">{{ agreement.partnerName }}</p>
                    </div>
                    <div class="flex items-center gap-2 mt-3 pt-3 border-t border-sky-200/50">
                      <span :class="badgeStyle(agreement.status).bg"
                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset">
                        <span :class="badgeStyle(agreement.status).dot" class="w-1.5 h-1.5 rounded-full" />
                        {{ agreement.status }}
                      </span>
                      <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset"
                        :class="getTypeBadgeClass(agreement.type)">
                        {{ agreement.type }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Section: Responsible Person -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                  </svg>
                  Focal Person
                </h4>
                <div class="bg-gradient-to-r from-sky-50 to-blue-50 rounded-xl p-4 border border-sky-100">
                  <div class="flex items-center gap-3">
                    <div
                      class="w-10 h-10 rounded-full bg-gradient-to-br from-sky-400 to-blue-500 flex items-center justify-center text-sm font-bold text-white shrink-0 shadow-sm">
                      {{ getInitials(agreement.responsiblePerson) }}
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-slate-800">{{ agreement.responsiblePerson }}</p>
                    </div>
                  </div>

                </div>
              </div>

              <!-- Section: Description -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                  </svg>
                  Description
                </h4>
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
                  <p class="text-sm text-slate-700 leading-relaxed">{{ agreement.description }}</p>
                </div>
              </div>

              <!-- Section: Document -->
              <div>
                <h4 class="text-xs font-bold tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                  </svg>
                  Document
                </h4>
                <div class="rounded-xl p-4 border"
                  :class="hasFile(agreement) ? 'bg-gradient-to-r from-emerald-50 to-teal-50 border-emerald-100/60' : 'bg-slate-50 border-slate-200/60'">
                  <div class="flex items-center gap-4">
                    <div
                      class="w-12 h-14 rounded-xl bg-white shadow-sm border flex items-center justify-center shrink-0"
                      :class="hasFile(agreement) ? 'border-emerald-100' : 'border-slate-200'">
                      <svg v-if="hasFile(agreement) && isImageFile(agreement.filePath)" class="w-6 h-6 text-emerald-500"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                      </svg>
                      <svg v-else class="w-6 h-6" :class="hasFile(agreement) ? 'text-emerald-500' : 'text-slate-400'"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-medium text-slate-800 truncate">{{ getFileName(agreement) }}</p>
                      <p v-if="agreement.fileName" class="text-xs text-slate-400 mt-0.5">{{ agreement.fileName }}</p>
                      <p v-else-if="hasFile(agreement)" class="text-xs text-slate-400 mt-0.5 truncate">{{
                        agreement.filePath }}</p>
                      <p v-else class="text-xs text-slate-400 mt-0.5 italic">No document uploaded</p>
                      <div v-if="hasFile(agreement)" class="flex items-center gap-2 mt-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-medium"
                          :class="getFileTypeBadge(agreement.filePath)">
                          {{ getFileExtension(agreement.filePath) }}
                        </span>
                        <span class="text-[10px] text-emerald-600 font-medium">Uploaded</span>
                      </div>
                    </div>
                    <button v-if="hasFile(agreement) && canDownloadDocument"
                      class="px-4 py-2 text-xs font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 rounded-lg shadow-sm shadow-blue-200 hover:shadow-md transition-all duration-200 shrink-0 focus:outline-none focus:ring-2 focus:ring-blue-500/40 active:scale-[0.97]"
                      @click="openFile">
                      <svg class="w-3.5 h-3.5 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                      </svg>
                      Download
                    </button>
                    <div v-else-if="hasFile(agreement) && !canDownloadDocument">
                      <span class="px-4 py-2 text-xs font-medium text-slate-400 bg-slate-50 rounded-lg">
                        Restricted
                      </span>
                    </div>
                    <button v-else disabled
                      class="px-4 py-2 text-xs font-medium text-slate-400 bg-slate-100 rounded-lg cursor-not-allowed shrink-0">
                      No File
                    </button>
                  </div>
                </div>
              </div>

              <!-- File Preview -->
              <div v-if="showFilePreview" class="rounded-xl border border-slate-200 overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 bg-slate-50 border-b border-slate-200">
                  <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    {{ getFileName(agreement) }}
                  </h4>
                  <button @click="closePreview"
                    class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-200/50 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
                <div v-if="loadingFile" class="flex items-center justify-center py-12">
                  <svg class="w-6 h-6 text-slate-400 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                  </svg>
                  <span class="ml-3 text-sm text-slate-500">Loading document...</span>
                </div>
                <div v-else-if="fileContent" class="p-4">
                  <pre
                    class="text-xs text-slate-700 font-mono whitespace-pre-wrap leading-relaxed max-h-60 overflow-y-auto bg-white rounded-lg p-3 border border-slate-100">{{ fileContent }}</pre>
                </div>
                <div v-else class="flex items-center justify-center py-8">
                  <div class="text-center">
                    <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24"
                      stroke="currentColor" stroke-width="1.5">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0 0 22.5 18.75V5.25A2.25 2.25 0 0 0 20.25 3H3.75A2.25 2.25 0 0 0 1.5 5.25v13.5A2.25 2.25 0 0 0 3.75 21Z" />
                    </svg>
                    <p class="text-sm text-slate-400">Image preview</p>
                    <p class="text-xs text-slate-300 mt-1">Image files are displayed in your system viewer</p>
                  </div>
                </div>
              </div>

              <!-- Footer meta -->
              <div class="border-t border-slate-100 pt-4 mt-6">
                <div class="flex justify-between text-xs text-slate-400">
                  <span class="flex items-center gap-1.5">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    Created: {{ formatDate(agreement.createdAt) }}
                  </span>
                  <span class="flex items-center gap-1.5">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182" />
                    </svg>
                    Updated: {{ formatDate(agreement.updatedAt) }}
                  </span>
                </div>
              </div>
            </div>

            <div v-else class="flex-1 flex items-center justify-center py-20">
              <p class="text-slate-500 text-sm font-medium">Loading agreement details...</p>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { usePermissionStore } from '../../../stores/permission';
import type { Agreement } from '../data/agreements';

const props = defineProps<{
  visible: boolean;
  agreement: Agreement | null;
}>();

const emit = defineEmits<{
  (e: 'close'): void;
}>();

const permissionStore = usePermissionStore();
const canDownloadDocument = permissionStore.hasPermission('agreement.download');

const showFilePreview = ref(false);
const fileContent = ref<string | null>(null);
const loadingFile = ref(false);

function handleBackdropClick(e: MouseEvent) {
  const target = e.target as HTMLElement;
  if (target.classList.contains('modal-backdrop')) {
    emit('close');
  }
}

function handleKeydown(e: KeyboardEvent) {
  if (e.key === 'Escape') {
    if (showFilePreview.value) {
      showFilePreview.value = false;
    } else {
      emit('close');
    }
  }
}

async function openFile() {
  if (!props.agreement || !hasFile(props.agreement)) return;

  if (props.agreement.fileUrl) {
    window.open(props.agreement.fileUrl, '_blank');
    return;
  }

  const baseUrl = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api';
  const downloadUrl = `${baseUrl.replace(/\/+$/, '')}/agreements/${props.agreement.dbId}/download-document`;

  showFilePreview.value = true;
  loadingFile.value = true;
  fileContent.value = null;

  try {
    const token = localStorage.getItem('auth_token');
    const resp = await fetch(downloadUrl, {
      headers: token ? { Authorization: `Bearer ${token}` } : {},
    });
    if (resp.ok) {
      const blob = await resp.blob();
      const url = URL.createObjectURL(blob);
      window.open(url, '_blank');
      setTimeout(() => URL.revokeObjectURL(url), 60000);
      showFilePreview.value = false;
    } else if (resp.status === 404) {
      fileContent.value = `[Document not found]\n\nThe file for this agreement was not found on the server.\n\nYou can upload a new document by editing this agreement.`;
    } else {
      const text = await resp.text();
      fileContent.value = text;
    }
  } catch {
    const ext = getFileExtension(props.agreement?.filePath || '');
    fileContent.value = `[File preview unavailable]\n\nFile: ${props.agreement?.filePath || 'N/A'}\nType: ${ext}\n\nThe document could not be loaded. This may be because:\n• The server is not running\n• The file path is invalid\n• You don't have permission to access this file`;
  } finally {
    loadingFile.value = false;
  }
}

function closePreview(): void {
  showFilePreview.value = false;
  fileContent.value = null;
}

function getInitials(name: string): string {
  return name
    .split(/\s+/)
    .filter(Boolean)
    .map((n) => n[0])
    .slice(0, 2)
    .join('')
    .toUpperCase();
}


function badgeStyle(status: string) {
  switch (status) {
    case 'Active':
      return { dot: 'bg-emerald-500', bg: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' };
    case 'Draft':
      return { dot: 'bg-slate-400', bg: 'bg-slate-50 text-slate-600 ring-slate-500/20' };
    case 'Inactive':
      return { dot: 'bg-slate-400', bg: 'bg-slate-50 text-slate-600 ring-slate-500/20' };
    case 'Expired':
      return { dot: 'bg-red-500', bg: 'bg-red-50 text-red-700 ring-red-600/20' };
    case 'Expiring':
      return { dot: 'bg-amber-500', bg: 'bg-amber-50 text-amber-700 ring-amber-600/20' };
    case 'Renewed':
      return { dot: 'bg-blue-500', bg: 'bg-blue-50 text-blue-700 ring-blue-600/20' };
    case 'Terminated':
      return { dot: 'bg-rose-500', bg: 'bg-rose-50 text-rose-700 ring-rose-600/20' };
    default:
      return { dot: 'bg-slate-400', bg: 'bg-slate-50 text-slate-600 ring-slate-500/20' };
  }
}

const typeBadgeColors: Record<string, string> = {
  'Partnership Agreement (MoU)': 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
  'Sponsorship Agreement': 'bg-amber-50 text-amber-700 ring-amber-600/20',
  'In-kind Donation Agreement': 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
  'In cash Donation Agreement': 'bg-green-50 text-green-700 ring-green-600/20',
  'Grant Agreement': 'bg-teal-50 text-teal-700 ring-teal-600/20',
  'Service Agreement': 'bg-cyan-50 text-cyan-700 ring-cyan-600/20',
  'Internship Agreement': 'bg-sky-50 text-sky-700 ring-sky-600/20',
  'Recruitment Agreement': 'bg-blue-50 text-blue-700 ring-blue-600/20',
  'Scholarship Agreement': 'bg-violet-50 text-violet-700 ring-violet-600/20',
  'Training Agreement': 'bg-purple-50 text-purple-700 ring-purple-600/20',
  'Consultancy Agreement': 'bg-pink-50 text-pink-700 ring-pink-600/20',
  'Collaboration Agreement': 'bg-rose-50 text-rose-700 ring-rose-600/20',
};

function getTypeBadgeClass(type: string): string {
  return typeBadgeColors[type] || 'bg-slate-50 text-slate-600 ring-slate-500/20';
}

function formatDate(dateStr: string): string {
  const date = new Date(dateStr);
  return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function getFileExtension(filePath: string): string {
  const parts = filePath.split('.');
  return parts.length > 1 ? parts.pop()!.toUpperCase() : 'FILE';
}

function getFileTypeBadge(filePath: string): string {
  const ext = getFileExtension(filePath);
  switch (ext) {
    case 'PDF': return 'bg-red-100 text-red-700';
    case 'TXT': return 'bg-blue-100 text-blue-700';
    case 'DOC': case 'DOCX': return 'bg-indigo-100 text-indigo-700';
    case 'XLS': case 'XLSX': return 'bg-emerald-100 text-emerald-700';
    case 'JPG': case 'JPEG': case 'PNG': case 'GIF': return 'bg-purple-100 text-purple-700';
    default: return 'bg-slate-100 text-slate-700';
  }
}

function hasFile(agreement: Agreement): boolean {
  return !!agreement.filePath;
}

function isImageFile(path: string): boolean {
  if (path.startsWith('data:image')) return true;
  const ext = path.split('.').pop()?.toLowerCase();
  return ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'].includes(ext || '');
}

function getFileName(agreement: Agreement): string {
  if (agreement.fileName) return agreement.fileName;
  if (!agreement.filePath) return 'No document uploaded';
  const parts = agreement.filePath.split('/');
  return parts.pop() || 'Document';
}
</script>

<style scoped>
.modal-fade-enter-active {
  transition: opacity 0.2s ease;
}

.modal-fade-leave-active {
  transition: opacity 0.15s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
  opacity: 0;
}

.modal-scale-enter-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.modal-scale-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}

.modal-scale-enter-from {
  opacity: 0;
  transform: scale(0.95) translateY(8px);
}

.modal-scale-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(8px);
}
</style>
