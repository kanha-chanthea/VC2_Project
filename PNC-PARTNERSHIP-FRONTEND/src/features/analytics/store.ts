import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { analyticsApi, type AnalyticsDashboard, type GrowthData } from "./api/analytics.api";

export const useAnalyticsStore = defineStore("analytics", () => {
  const dashboard = ref<AnalyticsDashboard | null>(null);
  const growthData = ref<GrowthData | null>(null);
  const loading = ref(false);
  const growthLoading = ref(false);
  const error = ref<string | null>(null);

  // KPI computed values
  const totalPartners = computed(() => dashboard.value?.kpis.totalPartners ?? 0);
  const activePartners = computed(() => dashboard.value?.kpis.activePartners ?? 0);
  const totalAgreements = computed(() => dashboard.value?.kpis.totalAgreements ?? 0);
  const activeAgreements = computed(() => dashboard.value?.kpis.activeAgreements ?? 0);
  const expiredAgreements = computed(() => dashboard.value?.kpis.expiredAgreements ?? 0);
  const expiringSoonAgreements = computed(() => dashboard.value?.kpis.expiringSoonAgreements ?? 0);

  // Chart data
  const partnersByIndustry = computed(() => dashboard.value?.partnersByIndustry ?? []);
  const partnersByOrganizationType = computed(() => dashboard.value?.partnersByOrganizationType ?? []);
  const agreementStatusDistribution = computed(() => dashboard.value?.agreementStatusDistribution ?? []);
  const agreementCategoryDistribution = computed(() => dashboard.value?.agreementCategoryDistribution ?? []);
  const topStrategicPartners = computed(() => dashboard.value?.topStrategicPartners ?? []);

  // Growth data
  const growthLabels = computed(() => growthData.value?.labels ?? []);
  const growthDataArr = computed(() => growthData.value?.data ?? []);

  async function loadDashboard(): Promise<void> {
    loading.value = true;
    error.value = null;
    try {
      const data = await analyticsApi.getDashboard();
      dashboard.value = data;
    } catch (err: any) {
      error.value = err?.message || "Failed to load analytics data.";
    } finally {
      loading.value = false;
    }
  }

  async function loadGrowthData(period: string = "month"): Promise<void> {
    growthLoading.value = true;
    try {
      const data = await analyticsApi.getPartnershipGrowth(period);
      growthData.value = data;
    } catch {
      // silently fail — fall back to empty data
      growthData.value = { labels: [], data: [] };
    } finally {
      growthLoading.value = false;
    }
  }

  function clearError(): void {
    error.value = null;
  }

  return {
    dashboard, growthData, loading, growthLoading, error,
    totalPartners, activePartners, totalAgreements, activeAgreements,
    expiredAgreements, expiringSoonAgreements,
    partnersByIndustry, partnersByOrganizationType,
    agreementStatusDistribution, agreementCategoryDistribution,
    topStrategicPartners,
    growthLabels, growthDataArr,
    loadDashboard, loadGrowthData, clearError,
  };
});
