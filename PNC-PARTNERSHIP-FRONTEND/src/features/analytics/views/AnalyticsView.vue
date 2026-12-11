<template>
  <div class="analytics-page">
    <div class="flex items-center justify-end mb-6">
      <AnalyticsReportDropdown @generate="handleGenerateReport" />
    </div>

    <!-- Error banner -->
    <div
      v-if="store.error && !loading"
      class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start gap-3"
    >
      <svg class="w-5 h-5 text-red-500 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <div class="flex-1">
        <p class="text-sm font-semibold text-red-800">Failed to load analytics data</p>
        <p class="text-xs text-red-600 mt-0.5">{{ store.error }}</p>
      </div>
      <button
        @click="reloadData"
        class="text-xs font-semibold text-red-700 hover:text-red-900 bg-red-100 hover:bg-red-200 px-3 py-1.5 rounded-lg transition-colors"
      >
        Retry
      </button>
    </div>

    <AnalyticsSkeletonLoader v-if="loading" />
    <template v-else>
      <!-- Section 1: Executive KPI Cards (6) -->
      <AnalyticsKpiCards :kpis="kpis" />

      <!-- Section 2: Partnership Analytics -->
      <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-4">
        <AnalyticsPartnershipChart
          ref="chartRef"
          :growth-labels="store.growthLabels"
          :growth-data="store.growthDataArr"
          :period="selectedPeriod"
          :loading="store.growthLoading"
          @update:period="onPeriodChange"
        />
        <AnalyticsIndustryDistribution
          ref="industryChartRef"
          :industry-counts="industryCounts"
        />
      </div>

      <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-4">
        <AnalyticsOrgTypeChart :data="store.partnersByOrganizationType" />
        <AnalyticsAgreementStatusChart :data="store.agreementStatusDistribution" />
      </div>

      <!-- Section 3 & 4: Agreement Analytics + Top Strategic Partners -->
      <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-4">
        <AnalyticsAgreementCategoriesChart :data="store.agreementCategoryDistribution" />
        <AnalyticsTopStrategicPartners :partners="store.topStrategicPartners" />
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, nextTick } from "vue";
import { useAnalyticsStore } from "../store";
import { useAnalyticsReport } from "../composables/useAnalyticsReport";
import type { ReportFormat } from "../components/AnalyticsReportDropdown.vue";

import AnalyticsSkeletonLoader from "../components/AnalyticsSkeletonLoader.vue";
import AnalyticsReportDropdown from "../components/AnalyticsReportDropdown.vue";
import AnalyticsKpiCards from "../components/AnalyticsKpiCards.vue";
import type { KpiItem } from "../components/AnalyticsKpiCards.vue";
import AnalyticsPartnershipChart from "../components/AnalyticsPartnershipChart.vue";
import AnalyticsIndustryDistribution from "../components/AnalyticsIndustryDistribution.vue";
import AnalyticsOrgTypeChart from "../components/AnalyticsOrgTypeChart.vue";
import AnalyticsAgreementStatusChart from "../components/AnalyticsAgreementStatusChart.vue";
import AnalyticsAgreementCategoriesChart from "../components/AnalyticsAgreementCategoriesChart.vue";
import AnalyticsTopStrategicPartners from "../components/AnalyticsTopStrategicPartners.vue";

const store = useAnalyticsStore();
const { generateReport } = useAnalyticsReport();

const loading = ref(true);
const selectedPeriod = ref("Month");
const chartRef = ref<InstanceType<typeof AnalyticsPartnershipChart> | null>(null);
const industryChartRef = ref<InstanceType<typeof AnalyticsIndustryDistribution> | null>(null);

// ─── KPI definitions ──────────────────────────────────────────────────────

const kpis = computed<KpiItem[]>(() => [
  {
    label: "Total Partners",
    value: store.totalPartners,
    bgClass: "bg-gradient-to-br from-blue-50 to-blue-100",
    icon: '<svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 111-4 0 2 2 0 014 0z" /></svg>',
  },
  {
    label: "Active Partners",
    value: store.activePartners,
    bgClass: "bg-gradient-to-br from-emerald-50 to-emerald-100",
    icon: '<svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
  },
  {
    label: "Total Agreements",
    value: store.totalAgreements,
    bgClass: "bg-gradient-to-br from-indigo-50 to-indigo-100",
    icon: '<svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>',
  },
  {
    label: "Active Agreements",
    value: store.activeAgreements,
    bgClass: "bg-gradient-to-br from-emerald-50 to-emerald-100",
    icon: '<svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
  },
  {
    label: "Expired Agreements",
    value: store.expiredAgreements,
    bgClass: "bg-gradient-to-br from-red-50 to-red-100",
    icon: '<svg class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
  },
  {
    label: "Agreements Expiring",
    value: store.expiringSoonAgreements,
    bgClass: "bg-gradient-to-br from-amber-50 to-amber-100",
    icon: '<svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
  },
]);

// ─── Industry distribution for existing bar chart ─────────────────────────

const industryCounts = computed(() => {
  const counts: Record<string, number> = {};
  store.partnersByIndustry.forEach((p) => {
    counts[p.industry] = (counts[p.industry] || 0) + p.count;
  });
  return counts;
});

// ─── Report generation ────────────────────────────────────────────────────

async function handleGenerateReport(format: ReportFormat) {
  const lineChartInstance = chartRef.value?.lineChartRef ?? null;
  const barChartInstance = industryChartRef.value?.barChartRef ?? null;

  const partnerData = store.topStrategicPartners.map((p, i) => ({
    "#": i + 1,
    Partner: p.partner_name,
    Industry: p.industry || "—",
    "Active Agreements": p.active_agreements,
    "Total Agreements": p.total_agreements,
  }));

  const kpiSummary = kpis.value.map((k) => ({
    Metric: k.label,
    Value: typeof k.value === "number" ? k.value.toLocaleString() : k.value,
    Change: "—",
  }));

  const total = Object.values(industryCounts.value).reduce((s, c) => s + c, 0);
  const industryData = Object.entries(industryCounts.value).map(
    ([industry, count]) => ({
      Industry: industry,
      Count: count,
      Percentage: ((count / total) * 100).toFixed(1) + "%",
    })
  );

  await generateReport(
    format,
    lineChartInstance,
    barChartInstance,
    partnerData,
    kpiSummary,
    industryData
  );
}

// ─── Period change handler ─────────────────────────────────────────────────

async function onPeriodChange(period: string) {
  selectedPeriod.value = period;
  await store.loadGrowthData(period.toLowerCase());
}

async function reloadData() {
  loading.value = true;
  try {
    await Promise.all([
      store.loadDashboard(),
      store.loadGrowthData(selectedPeriod.value.toLowerCase()),
    ]);
    await nextTick();
  } catch {
    // graceful
  } finally {
    loading.value = false;
  }
}

onMounted(reloadData);
</script>

<style scoped>
.analytics-page {
  animation: pageFadeIn 0.5s ease-out;
  overflow: hidden;
}

@keyframes pageFadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}
</style>
