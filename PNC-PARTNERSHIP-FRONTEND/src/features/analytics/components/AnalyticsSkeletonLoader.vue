<template>
  <div class="space-y-6">
    <!-- 6 KPI skeleton cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
      <div v-for="i in 6" :key="'kpi-' + i" class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100/80">
        <div class="flex items-center justify-between">
          <div class="space-y-3">
            <div class="h-3 w-24 bg-gray-200 rounded animate-pulse" />
            <div class="h-7 w-16 bg-gray-200 rounded animate-pulse" />
          </div>
          <div class="w-12 h-12 bg-gray-200 rounded-xl animate-pulse" />
        </div>
      </div>
    </div>

    <!-- 2-row x 2-col = 4 chart skeletons -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
      <div v-for="i in 4" :key="'chart-' + i" class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-center gap-2.5 mb-3">
          <div class="w-8 h-8 bg-gray-200 rounded-lg animate-pulse" />
          <div class="h-4 w-32 bg-gray-200 rounded animate-pulse" />
        </div>
        <div class="h-48 bg-gray-100 rounded-lg animate-pulse" />
      </div>
    </div>
  </div>
</template>
