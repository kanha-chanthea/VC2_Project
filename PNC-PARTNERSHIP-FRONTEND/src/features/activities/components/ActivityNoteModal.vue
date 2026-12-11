<template>
  <Transition name="modal-fade">
    <div
      v-if="visible"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
      @click.self="$emit('close')"
    >
      <Transition name="modal-scale">
        <div
          v-if="visible"
          class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] flex flex-col overflow-hidden"
        >
          <!-- Header -->
          <div class="sticky top-0 z-10 bg-white px-6 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
            <div class="flex items-center gap-2">
              <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 0 1-.923 1.785A5.969 5.969 0 0 0 6 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337Z" />
              </svg>
              <h3 class="text-lg font-bold text-slate-900">Notes</h3>
              <span class="text-xs font-medium text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">{{ activityNotes.length }}</span>
            </div>
            <button @click="$emit('close')" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="flex flex-1 overflow-hidden min-h-0">
            <!-- Left: Notes List -->
            <div :class="['flex flex-col overflow-hidden min-h-0', editingNoteId !== null ? 'w-1/2 border-r border-slate-200' : 'w-full']">
              <!-- Add Note Form -->
              <div v-if="!editingNoteId" class="shrink-0 px-5 pt-5 pb-3">
                <div class="border border-slate-200 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-blue-500/30 focus-within:border-blue-300 transition-all">
                  <div class="flex items-center gap-1 px-3 py-2 bg-slate-50 border-b border-slate-200 flex-wrap">
                    <button @click="execCmd('bold')" type="button" class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all font-bold" title="Bold">B</button>
                    <button @click="execCmd('italic')" type="button" class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all italic" title="Italic">I</button>
                    <button @click="execCmd('underline')" type="button" class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all underline" title="Underline">U</button>
                    <span class="w-px h-5 bg-slate-300 mx-1"></span>
                    <label @mousedown="saveSelectionOnOpen" class="relative p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all cursor-pointer group" title="Text color">
                      <span class="font-bold text-sm leading-none underline decoration-2 underline-offset-2">A</span>
                      <span class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-3 h-0.5 rounded-full" style="background: #ef4444;"></span>
                      <input type="color" @change="updateColor($event)" class="w-0 h-0 p-0 border-0 absolute overflow-hidden opacity-0" />
                    </label>
                  </div>
                  <div
                    ref="addEditorRef"
                    contenteditable="true"
                    class="w-full px-4 py-3 text-sm min-h-[120px] focus:outline-none"
                    @input="onAddEditorInput"
                    @keydown="onEditorKeydown"
                  ></div>
                </div>
                <div class="flex justify-end mt-3">
                  <button
                    @click="handleAddNote"
                    :disabled="adding || !stripHtml(newNoteContent).trim()"
                    class="px-4 py-2 text-sm font-semibold rounded-lg bg-blue-600 text-white hover:bg-blue-700 active:scale-[0.97] transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center gap-2"
                  >
                    <svg v-if="adding" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    {{ adding ? 'Adding...' : 'Add Note' }}
                  </button>
                </div>
              </div>

              <!-- Scrollable Notes -->
              <div class="flex-1 overflow-y-auto px-5 pb-5" style="max-height: 400px;">
                <div v-if="activityNotes.length === 0 && deletedNotes.length === 0" class="text-center py-8 text-sm text-slate-400">
                  No notes yet. Write the first note above.
                </div>
                <div v-if="activityNotes.length > 0" class="space-y-2">
                  <div
                    v-for="note in activityNotes"
                    :key="note.id"
                    class="bg-white rounded-lg border shadow-sm p-3 transition-all"
                    :class="note.id === editingNoteId ? 'border-amber-400 ring-1 ring-amber-200/50' : 'border-slate-200'"
                  >
                    <div class="flex items-start justify-between gap-1.5">
                      <div class="flex items-center gap-2 min-w-0">
                        <div class="w-5 h-5 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white text-[10px] font-bold shrink-0">
                          {{ getInitials(note.created_by) }}
                        </div>
                        <div class="min-w-0 leading-tight">
                          <p class="text-xs font-semibold text-slate-800 truncate">{{ note.created_by }}</p>
                          <p class="text-[10px] text-slate-400">{{ formatDateTime(note.created_at) }}</p>
                        </div>
                      </div>
                      <div class="flex items-center gap-0.5 shrink-0">
                        <button
                          @click="viewNote(note)"
                          class="p-1 rounded-md text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-all"
                          title="View Details"
                        >
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                          </svg>
                        </button>
                        <button
                          @click="startEdit(note)"
                          class="p-1 rounded-md text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-all"
                          title="Edit"
                        >
                          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                          </svg>
                        </button>
                        <button
                          @click="confirmDeleteNote(note)"
                          class="p-1 rounded-md text-slate-400 hover:text-red-600 hover:bg-red-50 transition-all"
                          title="Delete"
                        >
                          <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                          </svg>
                        </button>
                      </div>
                    </div>
                    <div class="mt-1.5 text-xs text-slate-700 leading-relaxed line-clamp-2 [&_*]:inline" v-html="note.content"></div>
                    <div v-if="note.edit_history.length > 0" class="mt-1 flex items-center gap-1">
                      <svg class="w-3 h-3 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" /></svg>
                      <span class="text-[10px] text-amber-500 font-medium">
                        edited by <strong class="font-semibold">{{ note.edit_history[note.edit_history.length - 1].edited_by }}</strong>
                        · {{ formatDateTime(note.edit_history[note.edit_history.length - 1].edited_at) }}
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Deleted Notes -->
                <div v-if="deletedNotes.length > 0" class="mt-4 pt-3 border-t border-slate-200">
                  <div class="flex items-center gap-1.5 mb-2">
                    <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    <span class="text-xs font-semibold text-slate-400">Deleted ({{ deletedNotes.length }})</span>
                  </div>
                  <div class="space-y-1.5">
                    <div
                      v-for="note in deletedNotes"
                      :key="note.id"
                      class="flex items-center gap-2 py-1.5 px-2 rounded-md bg-slate-50/50"
                    >
                      <div class="w-4 h-4 rounded-full bg-slate-300 flex items-center justify-center text-white text-[8px] font-bold shrink-0">
                        {{ getInitials(note.created_by) }}
                      </div>
                      <span class="text-xs text-slate-500 truncate flex-1">{{ note.created_by }}</span>
                      <span class="text-[10px] text-slate-400">{{ formatDateTime(note.created_at) }}</span>
                      <span v-if="note.edit_history.length > 0" class="text-[10px] text-slate-400">· {{ note.edit_history[note.edit_history.length - 1].edited_by }} · {{ formatDateTime(note.edit_history[note.edit_history.length - 1].edited_at) }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right: Edit Panel (visible only when editing) -->
            <div v-if="editingNoteId !== null" class="w-1/2 flex flex-col overflow-hidden min-h-0">
              <div class="shrink-0 px-5 pt-5 pb-3 border-b border-slate-100">
                <div class="flex items-center justify-between">
                  <h4 class="text-sm font-bold text-slate-800">Edit Note</h4>
                  <button @click="cancelEdit" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </div>
              <div class="flex-1 scroll-area px-5 py-4 space-y-4">
                <div v-if="editingNote">
                  <div class="border border-slate-200 rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-blue-500/30 focus-within:border-blue-300 transition-all">
                    <div class="flex items-center gap-1 px-3 py-2 bg-slate-50 border-b border-slate-200 flex-wrap">
                      <button @click="execCmd('bold')" type="button" class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all font-bold" title="Bold">B</button>
                      <button @click="execCmd('italic')" type="button" class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all italic" title="Italic">I</button>
                      <button @click="execCmd('underline')" type="button" class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all underline" title="Underline">U</button>
                      <span class="w-px h-5 bg-slate-300 mx-1"></span>
                      <label @mousedown="saveSelectionOnOpen" class="relative p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all cursor-pointer group" title="Text color">
                        <span class="font-bold text-sm leading-none underline decoration-2 underline-offset-2">A</span>
                        <span class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-3 h-0.5 rounded-full" style="background: #ef4444;"></span>
                        <input type="color" @change="updateColor($event)" class="w-0 h-0 p-0 border-0 absolute overflow-hidden opacity-0" />
                      </label>
                    </div>
                    <div
                      ref="editorRef"
                      contenteditable="true"
                      class="w-full px-4 py-3 text-sm min-h-[180px] focus:outline-none"
                      @input="onEditorInput"
                      @keydown="onEditorKeydown"
                    ></div>
                  </div>
                  <div class="flex justify-end gap-3 mt-4">
                    <button
                      @click="cancelEdit"
                      class="px-4 py-2 text-sm font-medium rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-all"
                    >
                      Cancel
                    </button>
                    <button
                      @click="confirmEdit"
                      :disabled="savingEdit"
                      class="px-4 py-2 text-sm font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700 shadow-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center gap-2"
                    >
                      <svg v-if="savingEdit" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                      </svg>
                      {{ savingEdit ? 'Saving...' : 'Save Changes' }}
                    </button>
                  </div>

                  <!-- Edit History -->
                  <div v-if="editingNote.edit_history.length > 0" class="mt-6">
                    <h5 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 sticky top-0 bg-white">Edit History</h5>
                    <div class="space-y-2 max-h-48 overflow-y-auto pr-1 custom-scrollbar">
                      <div
                        v-for="(entry, ei) in editingNote.edit_history"
                        :key="ei"
                        class="bg-slate-50 rounded-lg p-3 border border-slate-100"
                      >
                        <p class="text-xs text-slate-400 mb-1">edited by <strong class="font-semibold text-slate-500">{{ entry.edited_by }}</strong> · {{ formatDateTime(entry.edited_at) }}</p>
                        <div class="text-sm text-slate-600" v-html="entry.content"></div>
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

    <!-- Delete Confirmation Popup -->
    <Transition name="modal-fade">
      <div
        v-if="deletingNoteId !== null"
        class="fixed inset-0 z-[80] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
        @click.self="cancelDeleteNote"
      >
        <Transition name="modal-scale">
          <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden">
            <div class="px-6 py-5 text-center">
              <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">Delete Note</h3>
              <p class="text-sm text-slate-600">Are you sure you want to delete this note?</p>
            </div>
            <div class="px-6 py-4 border-t border-slate-100 flex justify-end gap-3">
              <button
                @click="cancelDeleteNote"
                class="px-4 py-2 text-sm font-medium rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 transition-all"
              >
                Cancel
              </button>
              <button
                @click="handleDeleteNote"
                class="px-4 py-2 text-sm font-semibold rounded-lg bg-red-600 text-white hover:bg-red-700 shadow-sm transition-all"
              >
                Delete
              </button>
            </div>
          </div>
        </Transition>
      </div>
  </Transition>

    <!-- View Details Popup -->
    <Transition name="modal-fade">
      <div
        v-if="viewingNote !== null"
        class="fixed inset-0 z-[80] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
        @click.self="closeViewNote"
      >
        <Transition name="modal-scale">
          <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[80vh] flex flex-col overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white text-xs font-bold shrink-0">
                  {{ getInitials(viewingNote.created_by) }}
                </div>
                <div>
                  <p class="text-sm font-semibold text-slate-800">{{ viewingNote.created_by }}</p>
                  <p class="text-[11px] text-slate-400">{{ formatDateTime(viewingNote.created_at) }}</p>
                </div>
              </div>
              <button @click="closeViewNote" class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            <div class="flex-1 overflow-y-auto px-6 py-5">
              <div class="text-sm text-slate-700 leading-relaxed" v-html="viewingNote.content"></div>
            </div>
            <div v-if="viewingNote.edit_history.length > 0" class="px-6 py-3 border-t border-slate-100 bg-slate-50">
              <p class="text-[11px] text-amber-500 font-medium">
                Last edited by <strong class="font-semibold">{{ viewingNote.edit_history[viewingNote.edit_history.length - 1].edited_by }}</strong>
                · {{ formatDateTime(viewingNote.edit_history[viewingNote.edit_history.length - 1].edited_at) }}
              </p>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick } from 'vue'
import { useActivityStore } from '../store'
import { useAuthStore } from '../../../stores/auth'
import type { ActivityData } from '../api/activity.api'
import type { NoteData } from '../api/note.api'

const props = defineProps<{
  visible: boolean
  activity: ActivityData | null
  saving?: boolean
}>()

const emit = defineEmits<{
  close: []
}>()

const activityStore = useActivityStore()
const authStore = useAuthStore()
const newNoteContent = ref('')
const editingNoteId = ref<number | null>(null)
const editContent = ref('')
const adding = ref(false)
const savingEdit = ref(false)
const editorRef = ref<HTMLDivElement | null>(null)
const addEditorRef = ref<HTMLDivElement | null>(null)
let savedRange: Range | null = null

function execCmd(command: string, value?: string) {
  const editor = editorRef.value
  const addEditor = addEditorRef.value
  const target = (editor && editor.contains(document.activeElement)) ? editor
    : (addEditor && addEditor.contains(document.activeElement)) ? addEditor
    : editor || addEditor
  if (!target) return
  target.focus()
  document.execCommand(command, false, value)
  target.focus()
  if (target === editor) onEditorInput()
  else onAddEditorInput()
}

function onEditorInput() {
  if (editorRef.value) {
    editContent.value = editorRef.value.innerHTML
  }
}

function onAddEditorInput() {
  if (addEditorRef.value) {
    newNoteContent.value = addEditorRef.value.innerHTML
  }
}

function onEditorKeydown(e: KeyboardEvent) {
  if (e.key === 'Tab') {
    e.preventDefault()
    document.execCommand('insertHTML', false, '&nbsp;&nbsp;&nbsp;&nbsp;')
  }
}

function saveSelectionOnOpen() {
  const sel = window.getSelection()
  if (sel && sel.rangeCount > 0) {
    savedRange = sel.getRangeAt(0).cloneRange()
  }
}

function updateColor(e: Event) {
  const input = e.target as HTMLInputElement
  const editor = (addEditorRef.value && addEditorRef.value.contains(document.activeElement))
    ? addEditorRef.value
    : editorRef.value
  if (!editor) return

  const color = input.value
  editor.focus()
  let range = savedRange
  const sel = window.getSelection()
  if (!range && sel && sel.rangeCount > 0) {
    range = sel.getRangeAt(0)
  }
  if (!range || !editor.contains(range.commonAncestorContainer)) {
    range = document.createRange()
    range.selectNodeContents(editor)
    range.collapse(false)
  }

  const span = document.createElement('span')
  span.style.color = color
  try {
    range.surroundContents(span)
  } catch {
    const fragment = range.extractContents()
    span.appendChild(fragment)
    range.insertNode(span)
  }
  if (sel) {
    sel.removeAllRanges()
    sel.addRange(range)
  }
  savedRange = null

  if (editor === editorRef.value) onEditorInput()
  else onAddEditorInput()
  const dot = input.previousElementSibling as HTMLElement
  if (dot) dot.style.background = color
}

function stripHtml(html: string): string {
  const div = document.createElement('div')
  div.innerHTML = html
  return div.textContent || div.innerText || ''
}

const activityNotes = computed(() => {
  if (!props.activity) return []
  return activityStore.getNotesByActivityId(props.activity.id)
})

const editingNote = computed<NoteData | undefined>(() => {
  if (editingNoteId.value === null || !props.activity) return undefined
  return activityNotes.value.find(n => n.id === editingNoteId.value)
})

watch(() => props.visible, async (val) => {
  if (val && props.activity) {
    newNoteContent.value = ''
    editingNoteId.value = null
    editContent.value = ''
    deletedNotes.value = []
    viewingNote.value = null
    if (addEditorRef.value) addEditorRef.value.innerHTML = ''
    await activityStore.loadNotes(props.activity.id)
  }
})

function getInitials(name: string): string {
  return name.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2) || '?'
}

function formatDateTime(dateStr: string): string {
  if (!dateStr) return ''
  const d = new Date(dateStr)
  return d.toLocaleDateString('en-US', {
    month: 'short', day: 'numeric', year: 'numeric',
    hour: '2-digit', minute: '2-digit',
  })
}

async function handleAddNote() {
  const text = stripHtml(newNoteContent.value).trim()
  if (!props.activity || !text) return
  adding.value = true
  const userName = authStore.user?.name || 'Unknown User'
  await activityStore.addNote(props.activity.id, newNoteContent.value || text, userName)
  newNoteContent.value = ''
  if (addEditorRef.value) addEditorRef.value.innerHTML = ''
  adding.value = false
}

async function startEdit(note: NoteData) {
  editingNoteId.value = note.id
  editContent.value = note.content
  await nextTick()
  if (editorRef.value) {
    editorRef.value.innerHTML = note.content
  }
}

function cancelEdit() {
  editingNoteId.value = null
  editContent.value = ''
  if (editorRef.value) editorRef.value.innerHTML = ''
}

async function confirmEdit() {
  const text = stripHtml(editContent.value).trim()
  if (!text || !props.activity || editingNoteId.value === null) return
  savingEdit.value = true
  const result = await activityStore.updateNote(props.activity.id, editingNoteId.value, editContent.value)
  if (result) {
    editingNoteId.value = null
    editContent.value = ''
  }
  savingEdit.value = false
}

const viewingNote = ref<NoteData | null>(null)

function viewNote(note: NoteData) {
  viewingNote.value = note
}

function closeViewNote() {
  viewingNote.value = null
}

const deletedNotes = ref<NoteData[]>([])

const deletingNoteId = ref<number | null>(null)
const deletingNoteContent = ref('')

function confirmDeleteNote(note: NoteData) {
  deletingNoteId.value = note.id
  deletingNoteContent.value = note.content
}

function cancelDeleteNote() {
  deletingNoteId.value = null
  deletingNoteContent.value = ''
}

async function handleDeleteNote() {
  if (!props.activity || deletingNoteId.value === null) return
  const id = deletingNoteId.value
  const content = deletingNoteContent.value
  const note = activityNotes.value.find(n => n.id === id)
  if (!note) return
  cancelDeleteNote()
  await activityStore.updateNote(props.activity.id, id, content)
  await activityStore.deleteNote(props.activity.id, id)
  deletedNotes.value.push(note)
  if (editingNoteId.value === id) {
    editingNoteId.value = null
    editContent.value = ''
  }
}
</script>

<style scoped>
.modal-fade-enter-active { transition: opacity 0.2s ease; }
.modal-fade-leave-active { transition: opacity 0.15s ease; }
.modal-fade-enter-from,
.modal-fade-leave-to { opacity: 0; }

.modal-scale-enter-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.modal-scale-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.modal-scale-enter-from { opacity: 0; transform: scale(0.95) translateY(8px); }
.modal-scale-leave-to { opacity: 0; transform: scale(0.95) translateY(8px); }

.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
