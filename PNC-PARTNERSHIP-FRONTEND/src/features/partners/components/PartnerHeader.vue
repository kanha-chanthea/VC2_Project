<template>
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <h1 class="text-2xl lg:text-3xl font-bold text-slate-900 tracking-tight">Partner management</h1>
  </div>
</template>

<script setup lang="ts">
import { usePartnerStore } from '../store';
const partnerStore = usePartnerStore();
</script>
