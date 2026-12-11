<template>
  <div class="flex flex-col min-h-screen bg-gray-50">
    <router-view />
  </div>
</template>

<script setup lang="ts">
import { onMounted } from "vue";
import { useAuthStore } from "./stores/auth";

onMounted(() => {
  const authStore = useAuthStore();
  // On app mount, refresh permissions/roles from the server
  // This ensures sidebar permission filtering works correctly
  authStore.checkAuth();
});
</script>

<style>
/* Global styles handled by Tailwind CSS */
</style>
