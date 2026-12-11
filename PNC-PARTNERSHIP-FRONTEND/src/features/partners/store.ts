import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { partnerApi, type CreatePartnerPayload } from "./api/partner.api";
import type { Partner } from "./data/partners";
import { useAppStore } from "../../stores/app";
import { useNotificationStore } from "../notifications/store";
import { alertIcons } from "../notifications/alertIcons";

export const usePartnerStore = defineStore("partner", () => {
  const partners = ref<Partner[]>([]);
  const loading = ref(false);
  const saving = ref(false);
  const error = ref<string | null>(null);

  const pagination = ref({
    currentPage: 1,
    perPage: 50,
    total: 0,
    lastPage: 1,
  });

  const totalPartners = computed(() => pagination.value.total);
  const activeCount = computed(() => partners.value.filter((p) => p.status === "Active").length);

  async function loadPartners(page = 1, perPage?: number): Promise<void> {
    const itemsPerPage = perPage ?? pagination.value.perPage;
    loading.value = true;
    error.value = null;
    try {
      const result = await partnerApi.getAll(page, itemsPerPage);
      partners.value = result.items;
      pagination.value = {
        currentPage: result.pagination.currentPage,
        // Preserve the default perPage when an override was passed (e.g. dashboard loading 500)
        perPage: perPage ? pagination.value.perPage : result.pagination.perPage,
        total: result.pagination.total,
        lastPage: result.pagination.lastPage,
      };
    } catch (err: any) {
      error.value = err?.message || "Failed to load partners.";
    } finally {
      loading.value = false;
    }
  }

  async function fetchPartnerById(dbId: number): Promise<Partner | undefined> {
    try {
      return await partnerApi.getById(dbId);
    } catch {
      return undefined;
    }
  }

  async function createPartner(payload: CreatePartnerPayload): Promise<boolean> {
    saving.value = true;
    error.value = null;

    try {
      const created = await partnerApi.create(payload);
      partners.value.unshift(created);

      // Add a local notification so the creator sees it immediately
      const partnerName = created.name || payload.partner_name;
      useNotificationStore().addLocalNotification({
        type: 'partner_registered',
        title: 'New Partner Registered',
        message: `${partnerName} has registered as a new partner.`,
      });

      // Show a rich toast alert with the partner name
      const meta = alertIcons['partner_registered'];
      useAppStore().addNotificationToast({
        title: 'New Partner Registered',
        message: `${partnerName} has registered as a new partner.`,
        notifType: 'partner_registered',
        icon: meta?.icon || '',
        dotClass: meta?.dotClass || 'bg-success',
      });

      useAppStore().success("Partner created successfully");
      return true;
    } catch (err: any) {
      const errData = err?.response?.data;
      let msg = errData?.message || err?.message || "Failed to create partner.";
      if (errData?.errors) {
        const details = Object.values(errData.errors).flat().join("; ");
        msg += `: ${details}`;
      }
      error.value = msg;

      const partnerName = payload.partner_name;
      const fallback: Partner = {
        name: partnerName,
        id: `LOCAL-${Date.now()}`,
        dbId: -Date.now(),
        sector: payload.organization_type || payload.partnership_type || "",
        industry: payload.industry || "",
        status: payload.status === "active" ? "Active" : payload.status === "inactive" ? "Inactive" : payload.status === "expiring" ? "Expiring" : payload.status === "expired" ? "Expired" : "Active",
      };
      partners.value.unshift(fallback);

      // Show the New Partner notification so the creator sees it even on API failure
      useNotificationStore().addLocalNotification({
        type: 'partner_registered',
        title: 'New Partner Registered',
        message: `${partnerName} has registered as a new partner.`,
      });

      const meta = alertIcons['partner_registered'];
      useAppStore().addNotificationToast({
        title: 'New Partner Registered',
        message: `${partnerName} — saved locally. ${msg}`,
        notifType: 'partner_registered',
        icon: meta?.icon || '',
        dotClass: meta?.dotClass || 'bg-success',
      });

      return true;
    } finally {
      saving.value = false;
    }
  }

  async function updatePartner(dbId: number, payload: Partial<CreatePartnerPayload>): Promise<boolean> {
    saving.value = true;
    error.value = null;

    const index = partners.value.findIndex((p) => p.dbId === dbId);
    const previous = index !== -1 ? { ...partners.value[index] } : null;

    if (previous) {
      partners.value[index] = { ...partners.value[index], ...payload as any, avatarUrl: previous.avatarUrl };
    }

    try {
      const updated = await partnerApi.update(dbId, payload);
      if (previous && index !== -1) {
        partners.value[index] = { ...updated, avatarUrl: updated.avatarUrl || previous.avatarUrl };
      }
      useAppStore().success("Partner updated successfully");
      return true;
    } catch (err: any) {
      if (previous && index !== -1) {
        partners.value[index] = previous;
      }
      const errData = err?.response?.data;
      let msg = errData?.message || err?.message || "Failed to update partner.";
      if (errData?.errors) {
        const details = Object.values(errData.errors).flat().join("; ");
        msg += `: ${details}`;
      }
      error.value = msg;
      useAppStore().error(msg);
      return false;
    } finally {
      saving.value = false;
    }
  }

  async function updatePartnerStatus(dbId: number, status: string): Promise<boolean> {
    saving.value = true;
    error.value = null;
    const index = partners.value.findIndex((p) => p.dbId === dbId);
    const previous = index !== -1 ? { ...partners.value[index] } : null;
    if (previous) partners.value[index] = { ...partners.value[index], status };

    try {
      const updated = await partnerApi.updateStatus(dbId, status.toLowerCase());
      if (updated && index !== -1) {
        partners.value[index] = { ...updated, avatarUrl: previous?.avatarUrl };
      }
      return true;
    } catch (err: any) {
      if (previous && index !== -1) partners.value[index] = previous;
      const errData = err?.response?.data;
      let msg = errData?.message || err?.message || 'Failed to update status.';
      if (errData?.errors) {
        const details = Object.values(errData.errors).flat().join('; ');
        msg += `: ${details}`;
      }
      error.value = msg;
      useAppStore().error(msg);
      return false;
    } finally {
      saving.value = false;
    }
  }

  async function removePartner(dbId: number): Promise<boolean> {
    saving.value = true;
    error.value = null;

    const index = partners.value.findIndex((p) => p.dbId === dbId);
    const previous = index !== -1 ? partners.value[index] : null;
    partners.value = partners.value.filter((p) => p.dbId !== dbId);

    try {
      const removed = await partnerApi.remove(dbId);
      if (!removed) {
        if (previous) partners.value.splice(index, 0, previous);
        error.value = "Partner not found.";
        return false;
      }
      useAppStore().success("Partner deleted successfully");
      return true;
    } catch (err: any) {
      if (previous) partners.value.splice(index, 0, previous);
      const msg = err?.response?.data?.message || err?.message || "Failed to delete partner.";
      error.value = msg;
      useAppStore().error(msg);
      return false;
    } finally {
      saving.value = false;
    }
  }

  function clearError(): void {
    error.value = null;
  }

  function setPage(page: number): void {
    if (page >= 1 && page <= pagination.value.lastPage) {
      pagination.value.currentPage = page;
      loadPartners(page);
    }
  }

  return {
    partners, loading, saving, error, pagination, totalPartners, activeCount,
    loadPartners, fetchPartnerById, createPartner, updatePartner, updatePartnerStatus, removePartner, clearError, setPage,
  };
});
