<template>
  <div class="admin-layout">
    <Navbar @toggle-sidebar="appStore.toggleSidebar" />

    <div class="layout-container">
      <Sidebar :open="appStore.sidebarOpen" @close="appStore.setSidebarOpen(false)" />

      <main class="main-content" :class="{ 'is-mini': appStore.sidebarMini }" :style="{ marginLeft: `${appStore.sidebarWidth}px` }" @click="handleMainClick">
        <div :class="['content-wrapper', { 'content-compact': compact }]">
          <div v-if="$slots.header || title" class="page-header">
            <slot name="header">
              <div class="header-default">
                <h1 class="page-title">{{ title }}</h1>
              </div>
            </slot>
          </div>
          <router-view />
        </div>
      </main>
    </div>

    <div v-if="appStore.sidebarOpen" class="sidebar-overlay md:hidden" @click="appStore.setSidebarOpen(false)" />

  </div>
</template>

<script setup lang="ts">
import { useAppStore } from "../stores/app";
import Navbar from "../components/layouts/Navbar.vue";
import Sidebar from "../components/layouts/Sidebar.vue";
import { useNotificationIntegrationOnMount } from "../features/notifications/useNotificationIntegration";

// Initialize real-time notification integration (SSE + polling)
useNotificationIntegrationOnMount();

interface Props {
  title?: string;
  compact?: boolean;
}

defineProps<Props>();

const appStore = useAppStore();

const handleMainClick = () => {
  if (window.innerWidth < 768 && appStore.sidebarOpen) {
    appStore.setSidebarOpen(false);
  }
};

window.addEventListener("resize", () => {
  if (window.innerWidth >= 768 && !appStore.sidebarOpen) {
    appStore.setSidebarOpen(true);
  }
});

</script>

<style scoped>
.admin-layout {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background-color: #f9fafb;
}

.layout-container {
  display: flex;
  flex: 1;
  margin-top: -8px;
}

.main-content {
  flex: 1;
  transition: margin-left 0.3s ease;
  overflow-y: auto;
  overflow-x: hidden;
}

.content-wrapper {
  padding: 32px 24px;
  max-width: 1400px;
  margin: 0 auto;
  width: 100%;
}

.content-compact {
  padding-top: 12px;
}

.page-header {
  margin-bottom: 24px;
}

.header-default {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.page-title {
  font-size: 28px;
  font-weight: 700;
  color: #1f2937;
  margin: 0;
}

.sidebar-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  z-index: 98;
}

/* Match sidebar widths at each breakpoint to prevent gaps */
@media (max-width: 1279px) and (min-width: 768px) {
  .main-content { margin-left: 200px !important; }
  .main-content.is-mini { margin-left: 64px !important; }
}

@media (min-width: 1280px) {
  .main-content.is-mini { margin-left: 80px !important; }
}

/* 1024px: compact padding, smaller title */
@media (max-width: 1279px) {
  .content-wrapper { padding: 24px 20px; }
  .page-title { font-size: 24px; }
  .page-header { margin-bottom: 20px; }
}

@media (max-width: 1023px) {
  .content-wrapper { padding: 20px 16px; }
  .page-header { margin-bottom: 18px; }
}

/* 768px: full-width, side-padding for safe area, smaller title */
@media (max-width: 767px) {
  .main-content { margin-left: 0 !important; width: 100%; }
  .content-wrapper { padding: 16px; }
  .page-title { font-size: 22px; }
  .page-header { margin-bottom: 16px; }
}

@media (max-width: 480px) {
  .content-wrapper { padding: 12px; }
  .page-title { font-size: 18px; }
}
</style>
