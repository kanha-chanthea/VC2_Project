<template>
  <span
    class="tooltip-wrapper"
    @mouseenter="onMouseEnter"
    @mouseleave="onMouseLeave"
  >
    <slot />
    <Teleport to="body">
      <Transition name="tooltip-fade">
        <div
          v-if="visible"
          ref="tooltipRef"
          class="tooltip-popup"
          :class="`tooltip--${position}`"
          :style="popupStyle"
          role="tooltip"
        >
          {{ text }}
          <span class="tooltip-arrow" aria-hidden="true" />
        </div>
      </Transition>
    </Teleport>
  </span>
</template>

<script setup lang="ts">
import { ref, nextTick, onMounted, onUnmounted, watch } from 'vue'

const props = withDefaults(defineProps<{
  text: string
}>(), {
  text: ''
})

const visible = ref(false)
const tooltipRef = ref<HTMLElement | null>(null)
const position = ref<'top' | 'bottom'>('top')
const popupStyle = ref<{ top: string; left: string }>({ top: '0px', left: '0px' })

let triggerEl: HTMLElement | null = null
let supportsHover = false

onMounted(() => {
  supportsHover = window.matchMedia('(hover: hover)').matches
})

function onMouseEnter(e: MouseEvent) {
  if (!supportsHover || !props.text) return
  triggerEl = e.currentTarget as HTMLElement
  visible.value = true
  nextTick(() => {
    if (triggerEl && tooltipRef.value) {
      positionTooltip()
    }
  })
}

function onMouseLeave() {
  visible.value = false
  triggerEl = null
}

function positionTooltip() {
  const el = triggerEl
  const tip = tooltipRef.value
  if (!el || !tip) return

  const rect = el.getBoundingClientRect()
  const tipW = tip.offsetWidth
  const tipH = tip.offsetHeight
  const gap = 6
  const arrowSize = 4

  // Decide above or below based on available viewport space
  const spaceAbove = rect.top
  const spaceBelow = window.innerHeight - rect.bottom
  const needsAbove = spaceAbove >= tipH + gap + arrowSize
  position.value = needsAbove ? 'top' : 'bottom'

  // Horizontal centering with viewport clamping
  const viewportMargin = 4
  let left = rect.left + rect.width / 2 - tipW / 2
  left = Math.max(viewportMargin, Math.min(left, window.innerWidth - tipW - viewportMargin))

  // Vertical position
  const top = needsAbove
    ? rect.top - tipH - gap - arrowSize
    : rect.bottom + gap + arrowSize

  popupStyle.value = { top: `${top}px`, left: `${left}px` }
}

function onScrollOrResize() {
  if (visible.value && triggerEl && tooltipRef.value) {
    positionTooltip()
  }
}

watch(visible, (val) => {
  // Always clean up before adding to guard against rapid toggles
  window.removeEventListener('scroll', onScrollOrResize)
  window.removeEventListener('resize', onScrollOrResize)
  if (val) {
    window.addEventListener('scroll', onScrollOrResize, { passive: true })
    window.addEventListener('resize', onScrollOrResize, { passive: true })
  }
})

onUnmounted(() => {
  window.removeEventListener('scroll', onScrollOrResize)
  window.removeEventListener('resize', onScrollOrResize)
})
</script>

<style scoped>
.tooltip-wrapper {
  display: inline-flex;
}

/* Teleported to body — scoped styles still apply in Vue 3 */
.tooltip-popup {
  position: fixed;
  z-index: 9999;
  padding: 5px 10px;
  border-radius: 6px;
  background: #1e293b;
  color: #fff;
  font-size: 11px;
  font-weight: 500;
  white-space: nowrap;
  line-height: 1.4;
  pointer-events: none;
  box-shadow: 0 4px 8px -2px rgba(0, 0, 0, 0.15), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
}

.tooltip-arrow {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  border: 4px solid transparent;
}

/* Arrow pointing down (tooltip above the button) */
.tooltip--top .tooltip-arrow {
  bottom: -8px;
  border-top-color: #1e293b;
}

/* Arrow pointing up (tooltip below the button) */
.tooltip--bottom .tooltip-arrow {
  top: -8px;
  border-bottom-color: #1e293b;
}

/* ── Transition ── */
.tooltip-fade-enter-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}
.tooltip-fade-leave-active {
  transition: opacity 0.1s ease;
}
.tooltip-fade-enter-from {
  opacity: 0;
  transform: translateY(4px);
}
.tooltip-fade-leave-to {
  opacity: 0;
}
.tooltip--bottom.tooltip-fade-enter-from {
  transform: translateY(-4px);
}
</style>
