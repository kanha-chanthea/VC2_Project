<template>
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <h1 class="text-2xl md:text-3xl font-bold text-slate-900 tracking-tight">Agreement management</h1>
  </div>
</template>

<script setup lang="ts">
import { useAgreementStore } from '../store';
const store = useAgreementStore();
</script>
