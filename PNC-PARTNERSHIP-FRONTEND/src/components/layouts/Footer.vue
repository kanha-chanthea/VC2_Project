<template>
  <footer class="border-t border-sky-100/70 bg-paper backdrop-blur-sm">
    <div class="max-w-full mx-auto px-6 py-5">
      <p class="text-center text-xs text-sky-400">
        &copy; {{ year }} PNC Partnership. All rights reserved.
      </p>
    </div>
  </footer>
</template>

<script setup lang="ts">
const year = new Date().getFullYear();
</script>
