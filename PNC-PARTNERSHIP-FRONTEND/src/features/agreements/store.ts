import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { agreementApi, type AgreementFilters } from './api/agreement.api';
import type { Agreement, AgreementStatus } from './data/agreements';
import { apiCache } from '../../services/cache';

export interface PaginationState {
  currentPage: number;
  perPage: number;
  total: number;
  lastPage: number;
}

const CACHE_KEY = 'agreements';

export const useAgreementStore = defineStore('agreement', () => {
  const agreements = ref<Agreement[]>([]);
  const loading = ref(false);
  const saving = ref(false);
  const error = ref<string | null>(null);

  const filters = ref<AgreementFilters>({
    search: '',
    status: '',
    type: '',
  });

  const pagination = ref<PaginationState>({
    currentPage: 1,
    perPage: 10,
    total: 0,
    lastPage: 1,
  });

  const filteredAgreements = computed(() => {
    let result = [...agreements.value];
    if (filters.value.search) {
      const q = filters.value.search.toLowerCase();
      result = result.filter(
        (a) =>
          a.title.toLowerCase().includes(q) ||
          a.partnerName.toLowerCase().includes(q) ||
          a.id.toLowerCase().includes(q) ||
          a.owner.toLowerCase().includes(q),
      );
    }
    if (filters.value.status) {
      result = result.filter((a) => a.status === filters.value.status);
    }
    if (filters.value.type) {
      result = result.filter((a) => a.type === filters.value.type);
    }
    return result;
  });

  const paginatedAgreements = computed(() => {
    const start = (pagination.value.currentPage - 1) * pagination.value.perPage;
    const end = start + pagination.value.perPage;
    return filteredAgreements.value.slice(start, end);
  });

  const totalFiltered = computed(() => filteredAgreements.value.length);

  // Single pass computed to avoid 6 separate iterations over the same array
  const agreementTotals = computed(() => {
    let active = 0, expiring = 0, expired = 0, activeMou = 0, expiringMou = 0, valueSum = 0;
    for (const a of agreements.value) {
      const status = a.status;
      if (status === 'Active') active++;
      else if (status === 'Expiring') expiring++;
      else if (status === 'Expired') expired++;
      if (a.type === 'Partnership Agreement (MoU)') {
        if (status === 'Active') activeMou++;
        else if (status === 'Expiring') expiringMou++;
      }
    }
    for (const a of filteredAgreements.value) {
      valueSum += a.value;
    }
    return { active, expiring, expired, activeMou, expiringMou, valueSum };
  });
  const totalActive = computed(() => agreementTotals.value.active);
  const totalExpiring = computed(() => agreementTotals.value.expiring);
  const totalExpired = computed(() => agreementTotals.value.expired);
  const totalActiveMou = computed(() => agreementTotals.value.activeMou);
  const totalExpiringMou = computed(() => agreementTotals.value.expiringMou);
  const totalValue = computed(() => agreementTotals.value.valueSum);

  const lastPage = computed(() => pagination.value.lastPage);

  const uniquePartners = computed(() => {
    const partners = new Set(agreements.value.map((a) => a.partnerName));
    return Array.from(partners).sort();
  });

  async function loadAgreements(force = false, page = 1, perPage?: number): Promise<void> {
    const itemsPerPage = perPage ?? pagination.value.perPage;
    if (!force) {
      const cached = apiCache.get<{ items: Agreement[]; pagination: any }>(CACHE_KEY);
      if (cached) {
        agreements.value = cached.items;
        pagination.value = { ...pagination.value, ...cached.pagination };
        return;
      }
    }

    loading.value = true;
    error.value = null;
    try {
      const result = await agreementApi.getAll(page, itemsPerPage);
      agreements.value = result.items;
      pagination.value = {
        currentPage: result.pagination.currentPage,
        // Preserve the default perPage when an override was passed (e.g. dashboard loading 500)
        perPage: perPage ? pagination.value.perPage : result.pagination.perPage,
        total: result.pagination.total,
        lastPage: result.pagination.lastPage,
      };
      apiCache.set(CACHE_KEY, result, 60000);
    } catch (err) {
      error.value = 'Failed to load agreements.';
    } finally {
      loading.value = false;
    }
  }

  function setFilters(newFilters: Partial<AgreementFilters>): void {
    filters.value = { ...filters.value, ...newFilters };
    pagination.value.currentPage = 1;
  }

  function setPage(page: number): void {
    if (page >= 1 && page <= lastPage.value) {
      pagination.value.currentPage = page;
    }
  }

  function setPerPage(count: number): void {
    pagination.value.perPage = count;
    pagination.value.currentPage = 1;
  }

  async function addAgreement(data: Record<string, any>): Promise<boolean> {
    saving.value = true;
    error.value = null;
    const tempId = `TEMP-${Date.now()}`;
    const optimistic: Agreement = {
      id: tempId, dbId: 0, title: data.title || '',
      partnerName: '', type: 'Partnership Agreement (MoU)' as const, value: 0,
      startDate: '', endDate: '', status: 'Draft', owner: '',
      responsiblePerson: '', reportingRequirements: '', filePath: '',
      description: data.description || '', createdAt: new Date().toISOString(),
      updatedAt: new Date().toISOString(),
    };
    agreements.value.unshift(optimistic);

    try {
      const created = await agreementApi.create(data);
      const index = agreements.value.findIndex((a) => a.id === tempId);
      if (index !== -1) agreements.value[index] = created;
      apiCache.invalidate(CACHE_KEY);


      return true;
    } catch (err: any) {
      agreements.value = agreements.value.filter((a) => a.id !== tempId);
      const detail = err?.data?.errors ? Object.values(err.data.errors).flat().join('; ') : null;
      error.value = detail || err?.message || 'Failed to create agreement.';
      return false;
    } finally {
      saving.value = false;
    }
  }

  async function updateAgreement(dbId: number, data: Record<string, any>): Promise<boolean> {
    saving.value = true;
    error.value = null;
    const index = agreements.value.findIndex((a) => a.dbId === dbId);
    const previous = index !== -1 ? { ...agreements.value[index] } : null;
    if (previous) agreements.value[index] = { ...agreements.value[index], ...data as any };

    try {
      const updated = await agreementApi.update(dbId, data);
      if (updated) {
        const idx = agreements.value.findIndex((a) => a.dbId === dbId);
        if (idx !== -1) agreements.value[idx] = updated;
      }
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err: any) {
      if (previous && index !== -1) agreements.value[index] = previous;
      const msg = err?.response?.data?.message || err?.message || 'Failed to update agreement.';
      error.value = msg;
      return false;
    } finally {
      saving.value = false;
    }
  }

  async function fetchAgreementById(dbId: number): Promise<Agreement | undefined> {
    try {
      return await agreementApi.getById(dbId);
    } catch {
      return undefined;
    }
  }

  async function updateAgreementStatus(dbId: number, status: AgreementStatus): Promise<boolean> {
    saving.value = true;
    error.value = null;
    const index = agreements.value.findIndex((a) => a.dbId === dbId);
    const previous = index !== -1 ? { ...agreements.value[index] } : null;
    if (previous) agreements.value[index] = { ...agreements.value[index], status };

    try {
      const updated = await agreementApi.updateStatus(dbId, status);
      if (updated) {
        const idx = agreements.value.findIndex((a) => a.dbId === dbId);
        if (idx !== -1) {
          agreements.value[idx] = { ...agreements.value[idx], ...updated, partnerName: agreements.value[idx].partnerName || updated.partnerName };
        }
      }
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err: any) {
      if (previous && index !== -1) agreements.value[index] = previous;
      const msg = err?.response?.data?.message || err?.message || 'Failed to update status.';
      error.value = msg;
      return false;
    } finally {
      saving.value = false;
    }
  }

  async function removeAgreement(dbId: number): Promise<boolean> {
    loading.value = true;
    error.value = null;
    const index = agreements.value.findIndex((a) => a.dbId === dbId);
    const previous = index !== -1 ? agreements.value[index] : null;
    agreements.value = agreements.value.filter((a) => a.dbId !== dbId);

    try {
      const removed = await agreementApi.remove(dbId);
      if (!removed) {
        if (previous) agreements.value.splice(index, 0, previous);
        error.value = 'Agreement not found.';
        return false;
      }
      if (pagination.value.currentPage > lastPage.value) {
        pagination.value.currentPage = lastPage.value;
      }
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err) {
      if (previous) agreements.value.splice(index, 0, previous);
      error.value = 'Failed to delete agreement.';
      return false;
    } finally {
      loading.value = false;
    }
  }

  function clearError(): void {
    error.value = null;
  }

  return {
    agreements, loading, saving, error, filters, pagination,
    filteredAgreements, paginatedAgreements, totalFiltered, totalActive, totalActiveMou,
    totalExpiring, totalExpiringMou, totalExpired, totalValue, lastPage, uniquePartners,
    loadAgreements, setFilters, setPage, setPerPage,
    addAgreement, updateAgreement, updateAgreementStatus, removeAgreement, fetchAgreementById, clearError,
  };
});
