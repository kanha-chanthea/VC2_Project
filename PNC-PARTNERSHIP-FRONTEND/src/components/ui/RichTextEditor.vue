<template>
  <div
    class="border rounded-xl overflow-hidden focus-within:ring-2 focus-within:ring-blue-500/30 focus-within:border-blue-300 transition-all"
    :class="[borderClass]"
  >
    <div class="flex items-center gap-1 px-3 py-2 bg-slate-50 border-b border-slate-200 flex-wrap">
      <button
        @click="execCmd('bold')"
        type="button"
        class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all font-bold"
        title="Bold"
      >B</button>
      <button
        @click="execCmd('italic')"
        type="button"
        class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all italic"
        title="Italic"
      >I</button>
      <button
        @click="execCmd('underline')"
        type="button"
        class="p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all underline"
        title="Underline"
      >U</button>
      <span class="w-px h-5 bg-slate-300 mx-1"></span>
      <label
        @mousedown="saveSelectionOnOpen"
        class="relative p-1.5 rounded-md text-slate-600 hover:bg-slate-200 hover:text-slate-800 transition-all cursor-pointer group"
        title="Text color"
      >
        <span class="font-bold text-sm leading-none underline decoration-2 underline-offset-2">A</span>
        <span
          class="absolute -bottom-0.5 left-1/2 -translate-x-1/2 w-3 h-0.5 rounded-full"
          :style="{ background: activeColor }"
        ></span>
        <input
          type="color"
          @change="updateColor($event)"
          class="w-0 h-0 p-0 border-0 absolute overflow-hidden opacity-0"
        />
      </label>
    </div>
    <div
      ref="editorRef"
      contenteditable="true"
      class="w-full px-4 py-3 text-sm min-h-[100px] focus:outline-none"
      :style="contentStyle"
      @input="onInput"
      @keydown="onKeydown"
    ></div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, nextTick } from 'vue'

const props = defineProps<{
  modelValue: string
  borderClass?: string
  contentStyle?: string
  minHeight?: string
}>()

const emit = defineEmits<{
  'update:modelValue': [value: string]
}>()

const editorRef = ref<HTMLDivElement | null>(null)
let savedRange: Range | null = null
const activeColor = ref('#ef4444')

// Sync content from props to editor
watch(() => props.modelValue, (val) => {
  if (editorRef.value && editorRef.value.innerHTML !== val) {
    editorRef.value.innerHTML = val
  }
})

// Set initial content
watch(editorRef, (el) => {
  if (el && !el.innerHTML) {
    el.innerHTML = props.modelValue
  }
}, { immediate: true })

function execCmd(command: string, value?: string) {
  const editor = editorRef.value
  if (!editor) return
  editor.focus()
  document.execCommand(command, false, value)
  editor.focus()
  onInput()
}

function onInput() {
  if (editorRef.value) {
    emit('update:modelValue', editorRef.value.innerHTML)
  }
}

function onKeydown(e: KeyboardEvent) {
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
  const editor = editorRef.value
  if (!editor) return

  const color = input.value
  activeColor.value = color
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

  onInput()
  // Update the color dot indicator
  const dot = input.previousElementSibling as HTMLElement
  if (dot) dot.style.background = color
}
</script>
