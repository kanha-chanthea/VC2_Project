<template>
  <aside
    class="fixed left-0 top-16 h-[calc(100vh-64px)] transition-all duration-300 z-40 flex sidebar"
    :class="{ 'sidebar-mini': appStore.sidebarMini }"
    :style="{ width: appStore.isSidebarExpanded || appStore.sidebarMini ? `${appStore.sidebarWidth}px` : '0px' }"
  >
    <div class="flex flex-col w-full bg-gradient-to-b from-sky-900 via-sky-950 to-[#082f49] border-r border-sky-800/50 overflow-hidden">
      <nav class="flex-1 overflow-y-auto scrollbar-thin px-1">
        <div class="py-5">
          <div v-if="appStore.isSidebarExpanded" class="px-4 m-4">
            <h3 class="text-[14px] font-bold text-paper/90 uppercase tracking-[0.20em]"></h3>
          </div>
          <ul class="space-y-1.5 px-2 text-paper/70">
            <li v-for="item in menuItems" :key="item.route">
              <router-link
                :to="item.route"
                class="flex items-center gap-4 px-4 py-3 text-paper/90 hover:text-paper rounded-xl hover:bg-info/15 transition-all duration-200 group"
                :class="{ 'justify-center': appStore.sidebarMini }"
                :title="appStore.sidebarMini ? item.label : ''"
              >
                <span class="w-5 h-5 flex-shrink-0 flex items-center justify-center group-hover:scale-110 transition-transform" v-html="item.icon" />
                <span v-if="appStore.isSidebarExpanded" class="text-sm font-medium">{{ item.label }}</span>
              </router-link>
            </li>
          </ul>
        </div>
      </nav>
      <div class="flex items-center justify-center py-3 border-t border-sky-800/30">
        <button
          @click="appStore.toggleSidebarMini"
          class="p-2 hover:bg-info/15 rounded-lg transition-all duration-200 text-paper/40 hover:text-paper"
          :title="appStore.sidebarMini ? 'Expand' : 'Collapse'"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" :d="appStore.sidebarMini ? 'M13 5l7 7-7 7M5 5l7 7-7 7' : 'M11 19l-7-7 7-7m8 14l-7-7 7-7'" />
          </svg>
        </button>
      </div>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useAppStore } from "../../stores/app";
import { usePermissionStore } from "../../stores/permission";
import { sidebarMenuItems } from "../../config/sidebar";

const appStore = useAppStore();
const permissionStore = usePermissionStore();

const menuItems = computed(() =>
  sidebarMenuItems.filter((item) => {
    // If multiple permissions defined, user only needs one (any match)
    if (item.permissions && item.permissions.length > 0) {
      return permissionStore.hasAnyPermission(item.permissions);
    }
    // Single permission check
    if (item.permission) {
      return permissionStore.hasPermission(item.permission);
    }
    // No permission required — visible to all
    return true;
  })
);
</script>

<style scoped>
.router-link-active.router-link-active {
  background-color: rgba(14, 164, 233, 0.186);
  color: #0ea5e9;
}

.sidebar {
  width: 260px !important;
}

.sidebar-mini {
  width: 80px !important;
}

@media (max-width: 1279px) {
  .sidebar { width: 200px !important; }
  .sidebar-mini { width: 64px !important; }
}

@media (max-width: 767px) {
  .sidebar { width: 280px !important; }
}

::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.08); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.15); }
</style>
