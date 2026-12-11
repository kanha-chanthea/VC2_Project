import apiClient from "../../../services/api";

// ─── KPI Types ─────────────────────────────────────────────────────────────

export interface AnalyticsKpis {
  totalPartners: number;
  activePartners: number;
  totalAgreements: number;
  activeAgreements: number;
  expiredAgreements: number;
  expiringSoonAgreements: number;
}

// ─── Chart Data Types ──────────────────────────────────────────────────────

export interface IndustryDistribution {
  industry: string;
  count: number;
}

export interface OrgTypeDistribution {
  type: string;
  count: number;
}

export interface AgreementStatusDistribution {
  status: string;
  count: number;
}

export interface AgreementCategoryDistribution {
  category: string;
  count: number;
  color: string;
}

export interface TopStrategicPartner {
  rank: number;
  partner_name: string;
  industry: string;
  organization_type: string;
  total_agreements: number;
  active_agreements: number;
  last_updated: string | null;
}

export interface GrowthData {
  labels: string[];
  data: number[];
}

// ─── Dashboard Response ────────────────────────────────────────────────────

export interface AnalyticsDashboard {
  kpis: AnalyticsKpis;
  partnersByIndustry: IndustryDistribution[];
  partnersByOrganizationType: OrgTypeDistribution[];
  agreementStatusDistribution: AgreementStatusDistribution[];
  agreementCategoryDistribution: AgreementCategoryDistribution[];
  topStrategicPartners: TopStrategicPartner[];
}

// ─── Mapping helper ────────────────────────────────────────────────────────

function mapDashboard(raw: Record<string, any>): AnalyticsDashboard {
  const d = raw?.data ?? raw;

  return {
    kpis: {
      totalPartners: Number(d?.kpis?.total_partners ?? 0),
      activePartners: Number(d?.kpis?.active_partners ?? 0),
      totalAgreements: Number(d?.kpis?.total_agreements ?? 0),
      activeAgreements: Number(d?.kpis?.active_agreements ?? 0),
      expiredAgreements: Number(d?.kpis?.expired_agreements ?? 0),
      expiringSoonAgreements: Number(d?.kpis?.expiring_soon_agreements ?? 0),
    },
    partnersByIndustry: Array.isArray(d?.partners_by_industry)
      ? d.partners_by_industry.map((p: any) => ({
          industry: p.industry ?? "Unknown",
          count: Number(p.count ?? 0),
        }))
      : [],
    partnersByOrganizationType: Array.isArray(d?.partners_by_organization_type)
      ? d.partners_by_organization_type.map((p: any) => ({
          type: p.type ?? "Unknown",
          count: Number(p.count ?? 0),
        }))
      : [],
    agreementStatusDistribution: Array.isArray(d?.agreement_status_distribution)
      ? d.agreement_status_distribution.map((a: any) => ({
          status: a.status ?? "Unknown",
          count: Number(a.count ?? 0),
        }))
      : [],
    agreementCategoryDistribution: Array.isArray(d?.agreement_category_distribution)
      ? d.agreement_category_distribution.map((a: any) => ({
          category: a.category ?? "Unknown",
          count: Number(a.count ?? 0),
          color: a.color ?? "#6366f1",
        }))
      : [],
    topStrategicPartners: Array.isArray(d?.top_strategic_partners)
      ? d.top_strategic_partners.map((p: any) => ({
          rank: Number(p.rank ?? 0),
          partner_name: p.partner_name ?? "",
          industry: p.industry ?? "",
          organization_type: p.organization_type ?? "",
          total_agreements: Number(p.total_agreements ?? 0),
          active_agreements: Number(p.active_agreements ?? 0),
          last_updated: p.last_updated ?? null,
        }))
      : [],
  };
}

function mapGrowth(raw: Record<string, any>): GrowthData {
  const d = raw?.data ?? raw;
  return {
    labels: Array.isArray(d?.labels) ? d.labels : [],
    data: Array.isArray(d?.data) ? d.data.map(Number) : [],
  };
}

// ─── API Methods ───────────────────────────────────────────────────────────

export const analyticsApi = {
  async getDashboard(): Promise<AnalyticsDashboard> {
    const { data: response } = await apiClient.get("/analytics/dashboard");
    return mapDashboard(response);
  },

  async getPartnershipGrowth(period: string = "month"): Promise<GrowthData> {
    const { data: response } = await apiClient.get("/analytics/partnership-growth", {
      params: { period },
    });
    return mapGrowth(response);
  },
};
