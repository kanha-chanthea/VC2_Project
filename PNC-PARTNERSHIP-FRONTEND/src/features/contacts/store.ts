import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { contactApi } from "./api/contact.api";
import { partnerApi } from "../partners/api/partner.api";
import type { ContactData, ContactFilters, PaginationMeta } from "../../services/types";
import { apiCache } from "../../services/cache";

// Increment version to force fresh data load if shape changed
const CACHE_KEY = "contacts_v2";

/** Normalize API status values to frontend values ("active" | "deactive") */
function normalizeStatus(status: unknown): string {
  return status && String(status).toLowerCase() === "active" ? "active" : "deactive";
}

export const useContactStore = defineStore("contact", () => {
  const contacts = ref<ContactData[]>([]);
  const loading = ref(false);
  const error = ref<string | null>(null);

  const filters = ref<ContactFilters>({
    search: "",
    position: "",
    primary: "",
    active: "",
  });

  const pagination = ref<PaginationMeta>({
    currentPage: 1,
    perPage: 10,
    total: 0,
    lastPage: 1,
  });

  const filteredContacts = computed(() => {
    let result = [...contacts.value];
    if (filters.value.search) {
      const q = filters.value.search.toLowerCase();
      result = result.filter(
        (c) =>
          (c.full_name || "").toLowerCase().includes(q) ||
          (c.email || "").toLowerCase().includes(q) ||
          (c.position || "").toLowerCase().includes(q) ||
          (c.phone || []).some((p) => p.toLowerCase().includes(q)) ||
          (c.partner?.partner_name || "").toLowerCase().includes(q),
      );
    }
    if (filters.value.position) {
      const q = filters.value.position.toLowerCase();
      result = result.filter(
        (c) => (c.position || "").toLowerCase().includes(q),
      );
    }
    if (filters.value.primary === "true") {
      result = result.filter((c) => c.is_primary === true);
    } else if (filters.value.primary === "false") {
      result = result.filter((c) => c.is_primary === false);
    }
    if (filters.value.active === "active") {
      result = result.filter((c) => c.status === "active");
    } else if (filters.value.active === "deactive") {
      result = result.filter((c) => c.status === "deactive");
    }
    return result;
  });

  const paginatedContacts = computed(() => {
    const start = (pagination.value.currentPage - 1) * pagination.value.perPage;
    const end = start + pagination.value.perPage;
    return filteredContacts.value.slice(start, end);
  });

  const totalFiltered = computed(() => filteredContacts.value.length);

  const lastPage = computed(() =>
    Math.max(1, Math.ceil(totalFiltered.value / pagination.value.perPage)),
  );

  const uniquePositions = computed(() => {
    const positions = new Set<string>();
    for (const c of contacts.value) {
      const pos = c.position;
      if (pos && typeof pos === 'string' && pos.trim()) {
        positions.add(pos.trim());
      }
    }
    return Array.from(positions).sort();
  });

  async function loadContacts(force = false): Promise<void> {
    if (!force) {
      const cached = apiCache.get<ContactData[]>(CACHE_KEY);
      if (cached) {
        contacts.value = cached.map((c) => ({
          ...c,
          status: normalizeStatus(c.status),
        }));
        return;
      }
    }

    loading.value = true;
    error.value = null;
    try {
      const rawContacts = await contactApi.getAll();

      // Normalize contacts — ensure string fields are always strings and status uses frontend format
      contacts.value = rawContacts.map((c) => ({
        ...c,
        full_name: c.full_name ?? "",
        position: c.position ?? "",
        email: c.email ?? "",
        phone: Array.isArray(c.phone) ? c.phone.map((p: any) => String(p ?? "")) : [],
        status: normalizeStatus(c.status),
      }));

      // Enrich contacts with partner names (list API may not include nested partner object)
      try {
        const { items: partnerItems } = await partnerApi.getAll();
        const partnerMap = new Map<number, string>();
        partnerItems.forEach((p) => {
          if (p.dbId && p.name) partnerMap.set(p.dbId, p.name);
        });
        contacts.value = contacts.value.map((c) => ({
          ...c,
          partner: c.partner || { id: c.partner_id, partner_name: partnerMap.get(c.partner_id) || "" },
        }));
      } catch {
        // Partner enrichment failed — table will show "N/A" for partner names
      }

      apiCache.set(CACHE_KEY, contacts.value, 60000);
      pagination.value.total = contacts.value.length;
      pagination.value.currentPage = 1;
    } catch (err) {
      error.value = "Failed to load contacts.";
    } finally {
      loading.value = false;
    }
  }

  function setFilters(newFilters: Partial<ContactFilters>): void {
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

  async function addContact(contactData: {
    partner_id: number;
    full_name: string;
    position: string;
    email: string;
    phone: string[];
    is_primary?: boolean;
    status?: string;
  }): Promise<boolean> {
    loading.value = true;
    error.value = null;
    const optimistic: ContactData = {
      id: -Date.now(),
      partner_id: contactData.partner_id,
      full_name: contactData.full_name,
      position: contactData.position,
      email: contactData.email,
      phone: [...contactData.phone],
      is_primary: contactData.is_primary || false,
      status: contactData.status || "active",
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString(),
    };
    contacts.value.unshift(optimistic);

    try {
      const created = await contactApi.create(contactData);
      const index = contacts.value.findIndex((c) => c.id === optimistic.id);
      if (index !== -1) {
        contacts.value[index] = {
          ...created,
          status: normalizeStatus(created.status),
        };
      }
      pagination.value.total = contacts.value.length;
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err) {
      contacts.value = contacts.value.filter((c) => c.id !== optimistic.id);
      error.value = "Failed to create contact.";
      return false;
    } finally {
      loading.value = false;
    }
  }

  async function addMultipleContacts(data: {
    partner_id: number;
    contacts: Array<{
      full_name: string;
      position: string;
      email: string;
      phone: string[];
      is_primary: boolean;
      is_active: boolean;
    }>;
  }): Promise<boolean> {
    loading.value = true;
    error.value = null;

    try {
      const createdContacts: ContactData[] = [];
      for (const person of data.contacts) {
        const created = await contactApi.create({
          partner_id: data.partner_id,
          full_name: person.full_name,
          position: person.position,
          email: person.email,
          phone: person.phone,
          is_primary: person.is_primary,
          status: person.is_active ? 'active' : 'deactive',
        });
        // Normalize status from API response
        createdContacts.push({
          ...created,
          status: normalizeStatus(created.status),
        });
      }

      // Prepend all created contacts
      contacts.value.unshift(...createdContacts);
      pagination.value.total = contacts.value.length;
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err) {
      error.value = "Failed to create some contacts.";
      return false;
    } finally {
      loading.value = false;
    }
  }

  async function updateContact(
    id: number,
    updates: {
      partner_id: number;
      full_name: string;
      position: string;
      email: string;
      phone: string[];
      is_primary?: boolean;
      status?: string;
    },
  ): Promise<boolean> {
    error.value = null;
    const index = contacts.value.findIndex((c) => c.id === id);
    const previous = index !== -1 ? { ...contacts.value[index] } : null;
    // Apply optimistic update immediately — UI updates right away
    if (previous) contacts.value[index] = { ...previous, ...updates };

    try {
      await contactApi.update(id, updates);
      // Keep the optimistic update as-is (don't replace with API response
      // which may be incomplete). Just invalidate cache so next full load
      // gets the fresh data from server.
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err) {
      // API failed — rollback to previous state
      if (previous && index !== -1) contacts.value[index] = previous;
      error.value = "Failed to update contact.";
      return false;
    }
  }

  async function fetchContactById(id: number): Promise<ContactData | undefined> {
    try {
      return await contactApi.getById(id);
    } catch {
      return undefined;
    }
  }

  async function removeContact(id: number): Promise<boolean> {
    loading.value = true;
    error.value = null;
    const index = contacts.value.findIndex((c) => c.id === id);
    const previous = index !== -1 ? contacts.value[index] : null;
    contacts.value = contacts.value.filter((c) => c.id !== id);

    try {
      await contactApi.remove(id);
      pagination.value.total = contacts.value.length;
      if (pagination.value.currentPage > lastPage.value) {
        pagination.value.currentPage = lastPage.value;
      }
      apiCache.invalidate(CACHE_KEY);
      return true;
    } catch (err) {
      if (previous) contacts.value.splice(index, 0, previous);
      error.value = "Failed to delete contact.";
      return false;
    } finally {
      loading.value = false;
    }
  }

  function clearError(): void {
    error.value = null;
  }

  return {
    contacts, loading, error, filters, pagination,
    filteredContacts, paginatedContacts, totalFiltered, lastPage, uniquePositions,
    loadContacts, setFilters, setPage, setPerPage,
    addContact, addMultipleContacts, updateContact, removeContact, fetchContactById, clearError,
  };
});
