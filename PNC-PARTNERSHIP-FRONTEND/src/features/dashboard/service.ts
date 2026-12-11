import apiClient from "../../services/api";

export interface BarItem {
  label: string;
  count: number;
}

export interface DashboardStats {
  totalPartners: number;
  activePartners: number;
  inactivePartners: number;
  totalContacts: number;
  activeContacts: number;
  totalAgreements: number;
  pendingAgreements: number;
  totalUsers: number;
  barData: BarItem[];
}

export const dashboardService = {
  async fetchStats(): Promise<DashboardStats> {
    const { data } = await apiClient.get("/dashboard/stats");
    return data?.data as DashboardStats;
  },
};
