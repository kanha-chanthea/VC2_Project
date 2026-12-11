<template>
  <div class="roles-management">
    <div v-if="loading" class="flex items-center justify-center py-16">
      <div class="flex flex-col items-center gap-3">
        <div class="w-8 h-8 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
        <p class="text-sm text-slate-500">Loading roles and permissions...</p>
      </div>
    </div>

    <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
      <div class="flex items-center gap-3">
        <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
        </svg>
        <div class="flex-1">
          <p class="text-sm font-medium text-red-800">Failed to load data</p>
          <p class="text-xs text-red-600 mt-0.5">{{ error }}</p>
        </div>
        <button @click="fetchData()"
          class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 rounded-lg transition-colors">
          Retry
        </button>
      </div>
    </div>

    <template v-if="!loading && !error">
      <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm mb-6">
        <div class="px-5 py-4 border-b border-slate-100">
          <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
              <h2 class="text-lg font-semibold text-slate-900">Role-Based Permissions</h2>
              <p class="text-xs text-slate-500 mt-0.5">
                {{ Object.keys(groupedPermissions).length }} permission groups &middot;
                {{ totalPermissionCount }} permissions &middot;
                {{ displayRoles.length }} roles
              </p>
            </div>
            <button v-if="canCreateRoles" @click="openCreateModal"
              class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 transition-all duration-200 shadow-sm whitespace-nowrap">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
              </svg>
              <span>Create Role</span>
            </button>
          </div>
        </div>

        <div class="px-5 py-4">
          <div class="flex flex-wrap gap-3">
            <div
              v-for="role in displayRoles"
              :key="role.id"
              class="relative"
            >
              <button
                @click="editingForGridRole = editingForGridRole?.id === role.id ? null : role"
                :class="[
                  'group flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-medium transition-all duration-200 border-2',
                  editingForGridRole?.id === role.id
                    ? 'ring-2 ring-indigo-500/30 border-indigo-300 bg-indigo-50 text-indigo-700 shadow-sm'
                    : 'border-transparent bg-slate-50 text-slate-600 hover:bg-slate-100 hover:border-slate-200',
                ]"
              >
                <span
                  class="w-7 h-7 rounded-lg flex items-center justify-center text-white text-[10px] font-bold shrink-0 shadow-sm"
                  :style="{ background: roleColor(role.name) }"
                >
                  {{ roleInitials(role.name) }}
                </span>
                <div class="flex flex-col items-start leading-tight">
                  <span class="text-sm font-semibold" :class="editingForGridRole?.id === role.id ? 'text-indigo-700' : 'text-slate-800'">{{ role.name }}</span>
                  <span class="text-[10px] text-slate-400 font-medium">{{ getRolePermCount(role) }} permissions</span>
                </div>
                <svg class="w-3.5 h-3.5 ml-1 text-slate-300 group-hover:text-slate-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
              </button>

              <Transition name="dropdown">
                <div
                  v-if="editingForGridRole?.id === role.id"
                  class="absolute top-full mt-1.5 left-1/2 -translate-x-1/2 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-50 min-w-[140px]"
                >
                  <button
                    v-if="canEditRoles"
                    @click="openEditModal(role)"
                    class="w-full text-left px-3.5 py-2 text-xs font-medium text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 flex items-center gap-2.5 transition-colors"
                  >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    Edit Role
                  </button>
                  <button
                    v-if="canDeleteRoles && !isDefaultRole(role.name)"
                    @click="confirmDeleteRole(role)"
                    class="w-full text-left px-3.5 py-2 text-xs font-medium text-red-600 hover:bg-red-50 flex items-center gap-2.5 transition-colors"
                  >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    Delete Role
                  </button>
                </div>
              </Transition>
            </div>
          </div>
        </div>
      </div>

      <!-- Permission Group Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
          v-for="(perms, groupName) in groupedPermissions"
          :key="groupName"
          class="bg-white rounded-2xl shadow-sm border border-slate-200/70 overflow-hidden"
        >
          <div
            class="px-5 py-3 border-b-2"
            :style="{ borderColor: groupAccentColor(groupName) }"
          >
            <h3 class="text-sm font-semibold" :class="groupTitleColor(groupName)">
              {{ groupName }}
            </h3>
          </div>

          <div class="divide-y divide-slate-100">
            <div
              v-for="perm in perms"
              :key="perm.id"
              class="px-5 py-3 flex items-center justify-between hover:bg-slate-50/50 transition-colors"
            >
              <span class="text-sm text-slate-600 font-medium truncate mr-3 min-w-0">
                {{ perm.display_name }}
              </span>

              <div class="flex items-center gap-1 overflow-x-auto pb-0.5 scrollbar-thin">
                <label
                  v-for="role in nonAdminRoles"
                  :key="role.id"
                  class="flex items-center gap-1 cursor-pointer select-none px-1.5 py-1 rounded-lg hover:bg-slate-100 transition-colors shrink-0"
                >
                  <input
                    type="checkbox"
                    :checked="isChecked(perm.id, role.name)"
                    @change="togglePermission(perm.id, role.name)"
                    class="w-3 h-3 rounded border-slate-300 text-indigo-600 focus:ring-2 focus:ring-indigo-500/30 cursor-pointer"
                  />
                  <span class="text-[10px] text-slate-400 font-medium capitalize whitespace-nowrap">
                    {{ roleLabel(role.name) }}
                  </span>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="Object.keys(groupedPermissions).length > 0" class="flex justify-end mt-8">
        <button
          @click="savePermissions"
          :disabled="saving || !hasChanges()"
          class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 shadow-sm"
        >
          <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
          <svg v-else class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
          </svg>
          <span>{{ saving ? 'Saving...' : 'Save Permissions' }}</span>
        </button>
      </div>
    </template>

    <!-- Create/Edit Role Modal -->
    <Transition name="modal">
      <div v-if="showRoleModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="closeRoleModal">
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
          <div class="flex items-center justify-between mb-5">
            <h3 class="text-lg font-semibold text-slate-900">
              {{ editingRole ? 'Edit Role' : 'Create Role' }}
            </h3>
            <button @click="closeRoleModal" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <form @submit.prevent="handleRoleSubmit">
            <div class="mb-4">
              <label class="block text-xs font-medium text-slate-600 mb-1.5">Role Name</label>
              <input v-model="roleForm.name" type="text" required
                class="block w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all bg-white"
                placeholder="e.g. Editor" />
            </div>
            <div class="flex items-center justify-end gap-3 mt-6">
              <button type="button" @click="closeRoleModal"
                class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition-colors">
                Cancel
              </button>
              <button type="submit" :disabled="roleSubmitting || !roleForm.name.trim()"
                class="px-5 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-sm">
                {{ roleSubmitting ? 'Saving...' : editingRole ? 'Update Role' : 'Create Role' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Transition>

    <!-- Delete Confirmation Modal -->
    <Transition name="modal">
      <div v-if="showDeleteConfirm" class="fixed inset-0 z-50 flex items-center justify-center p-4" @click.self="showDeleteConfirm = false">
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
          <div class="text-center">
            <div class="w-12 h-12 mx-auto rounded-full bg-red-100 flex items-center justify-center mb-4">
              <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
              </svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-900 mb-2">Delete Role</h3>
            <p class="text-sm text-slate-500 mb-1">Are you sure you want to delete the role</p>
            <p class="text-sm font-semibold text-slate-900">"{{ deletingRole?.name }}"?</p>
            <p class="text-xs text-slate-400 mt-2">This action cannot be undone.</p>
          </div>
          <div class="flex items-center gap-3 mt-6">
            <button @click="showDeleteConfirm = false"
              class="flex-1 px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition-colors">
              Cancel
            </button>
            <button @click="handleDeleteRole" :disabled="deleteSubmitting"
              class="flex-1 px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-sm">
              {{ deleteSubmitting ? 'Deleting...' : 'Delete' }}
            </button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Toast -->
    <Transition
      enter-active-class="transform transition-all duration-300 ease-out"
      enter-from-class="translate-y-2 opacity-0"
      leave-active-class="transform transition-all duration-200 ease-in"
      leave-to-class="translate-y-2 opacity-0">
      <div v-if="toast.show"
        class="fixed top-20 right-6 z-[60] flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg border"
        :class="toast.type === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-red-50 border-red-200 text-red-700'">
        <svg v-if="toast.type === 'success'" class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <svg v-else class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="text-sm font-medium">{{ toast.message }}</span>
        <button @click="toast.show = false" class="ml-2 hover:opacity-70">&times;</button>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, reactive } from "vue";
import { useAuthStore } from "../../../stores/auth";
import { usePermissionStore } from "../../../stores/permission";
import { roleService, type RoleData, type PermissionData, type GroupedPermissions } from "../service";

const authStore = useAuthStore();
const permissionStore = usePermissionStore();

const canCreateRoles = computed(() => permissionStore.hasPermission("role.create"));
const canEditRoles = computed(() => permissionStore.hasPermission("role.update"));
const canDeleteRoles = computed(() => permissionStore.hasPermission("role.delete"));

const roles = ref<RoleData[]>([]);
const groupedPermissions = ref<GroupedPermissions>({});
const loading = ref(true);
const error = ref<string | null>(null);
const saving = ref(false);

const permissionRoleMap = ref<Record<number, string[]>>({});
let initialSnapshot = "";

const showRoleModal = ref(false);
const editingRole = ref<RoleData | null>(null);
const editingForGridRole = ref<RoleData | null>(null);
const roleForm = reactive({ name: "" });
const roleSubmitting = ref(false);

const showDeleteConfirm = ref(false);
const deletingRole = ref<RoleData | null>(null);
const deleteSubmitting = ref(false);

const toast = reactive({ show: false, message: "", type: "success" as "success" | "error" });

function showToast(message: string, type: "success" | "error" = "success") {
  toast.show = true;
  toast.message = message;
  toast.type = type;
  setTimeout(() => { toast.show = false; }, 4000);
}

const DEFAULT_ROLES = ["Admin", "Partnership Officer", "Manager"];

function isDefaultRole(name: string): boolean {
  return DEFAULT_ROLES.includes(name);
}

const displayRoles = computed(() => roles.value);

const nonAdminRoles = computed(() =>
  roles.value.filter((r) => r.name !== "Admin" && r.name !== "Administrator")
);

const totalPermissionCount = computed(() => {
  let count = 0;
  for (const perms of Object.values(groupedPermissions.value)) {
    count += perms.length;
  }
  return count;
});

const permissionById = computed(() => {
  const map = new Map<number, PermissionData>();
  for (const group of Object.values(groupedPermissions.value)) {
    for (const perm of group) {
      map.set(perm.id, perm);
    }
  }
  return map;
});

function isChecked(permId: number, roleName: string): boolean {
  return permissionRoleMap.value[permId]?.includes(roleName) ?? false;
}

function togglePermission(permId: number, roleName: string) {
  const current = permissionRoleMap.value[permId] || [];
  const updated = current.includes(roleName)
    ? current.filter((r) => r !== roleName)
    : [...current, roleName];
  permissionRoleMap.value = { ...permissionRoleMap.value, [permId]: updated };
}

function buildMatrix(fetchedRoles: RoleData[]) {
  const matrix: Record<number, string[]> = {};
  for (const role of fetchedRoles) {
    if (role.permissions) {
      for (const perm of role.permissions) {
        if (!matrix[perm.id]) matrix[perm.id] = [];
        if (!matrix[perm.id].includes(role.name)) {
          matrix[perm.id].push(role.name);
        }
      }
    }
  }
  permissionRoleMap.value = matrix;
  initialSnapshot = JSON.stringify(matrix);
}

function hasChanges(): boolean {
  return JSON.stringify(permissionRoleMap.value) !== initialSnapshot;
}

function getRolePermCount(role: RoleData): number {
  let count = 0;
  for (const roleNames of Object.values(permissionRoleMap.value)) {
    if (roleNames.includes(role.name)) count++;
  }
  return count;
}

function roleLabel(name: string): string {
  if (name === "Partnership Officer") return "Officer";
  return name;
}

async function fetchData() {
  loading.value = true;
  error.value = null;
  try {
    const [fetchedRoles, perms] = await Promise.all([
      roleService.fetchRoles(),
      roleService.fetchPermissions(),
    ]);
    roles.value = fetchedRoles;
    groupedPermissions.value = perms;
    buildMatrix(fetchedRoles);
  } catch (err: unknown) {
    error.value = err instanceof Error ? err.message : "Failed to load data";
  } finally {
    loading.value = false;
  }
}

async function savePermissions() {
  if (!hasChanges()) return;
  saving.value = true;
  try {
    const lookup = permissionById.value;
    for (const role of nonAdminRoles.value) {
      const permNames: string[] = [];
      for (const [permIdStr, roleNames] of Object.entries(permissionRoleMap.value)) {
        if (roleNames.includes(role.name)) {
          const perm = lookup.get(Number(permIdStr));
          if (perm) permNames.push(perm.name);
        }
      }
      await roleService.syncPermissions(role.id, permNames);
    }
    const refreshed = await roleService.fetchRoles();
    roles.value = refreshed;
    buildMatrix(refreshed);
    authStore.checkAuth();
    showToast("Permissions saved successfully.");
  } catch (err: unknown) {
    showToast(err instanceof Error ? err.message : "Failed to save permissions.", "error");
  } finally {
    saving.value = false;
  }
}

const ROLE_COLORS: Record<string, string> = {
  Admin: "linear-gradient(135deg, #7c3aed, #a78bfa)",
  "Partnership Officer": "linear-gradient(135deg, #0891b2, #22d3ee)",
  Manager: "linear-gradient(135deg, #2563eb, #60a5fa)",
};

const ROLE_PALETTE = [
  "linear-gradient(135deg, #64748b, #94a3b8)",
  "linear-gradient(135deg, #059669, #34d399)",
  "linear-gradient(135deg, #d97706, #fbbf24)",
  "linear-gradient(135deg, #dc2626, #f87171)",
  "linear-gradient(135deg, #8b5cf6, #c084fc)",
  "linear-gradient(135deg, #ec4899, #f9a8d4)",
  "linear-gradient(135deg, #14b8a6, #5eead4)",
  "linear-gradient(135deg, #f97316, #fb923c)",
  "linear-gradient(135deg, #6366f1, #818cf8)",
  "linear-gradient(135deg, #84cc16, #bef264)",
];

let paletteIndex = 0;
const roleCache = new Map<string, string>();

function roleColor(name: string): string {
  if (ROLE_COLORS[name]) return ROLE_COLORS[name];
  if (roleCache.has(name)) return roleCache.get(name)!;
  const color = ROLE_PALETTE[paletteIndex % ROLE_PALETTE.length];
  paletteIndex++;
  roleCache.set(name, color);
  return color;
}

function roleInitials(name: string): string {
  const parts = name.trim().split(/\s+/);
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
  return parts.map((n) => n[0]).join("").toUpperCase().slice(0, 2);
}

function openCreateModal() {
  editingRole.value = null;
  roleForm.name = "";
  showRoleModal.value = true;
}

function openEditModal(role: RoleData) {
  editingRole.value = role;
  editingForGridRole.value = null;
  roleForm.name = role.name;
  showRoleModal.value = true;
}

function closeRoleModal() {
  showRoleModal.value = false;
  editingRole.value = null;
  roleForm.name = "";
}

async function handleRoleSubmit() {
  if (!roleForm.name.trim()) return;
  roleSubmitting.value = true;
  try {
    if (editingRole.value) {
      await roleService.updateRole(editingRole.value.id, { name: roleForm.name });
      showToast(`Role "${roleForm.name}" updated successfully`);
    } else {
      await roleService.createRole(roleForm.name);
      showToast(`Role "${roleForm.name}" created successfully`);
    }
    closeRoleModal();
    const refreshed = await roleService.fetchRoles();
    roles.value = refreshed;
    buildMatrix(refreshed);
  } catch (err: unknown) {
    showToast(err instanceof Error ? err.message : "Operation failed", "error");
  } finally {
    roleSubmitting.value = false;
  }
}

function confirmDeleteRole(role: RoleData) {
  editingForGridRole.value = null;
  deletingRole.value = role;
  showDeleteConfirm.value = true;
}

async function handleDeleteRole() {
  if (!deletingRole.value) return;
  deleteSubmitting.value = true;
  try {
    const name = deletingRole.value.name;
    await roleService.deleteRole(deletingRole.value.id);
    showToast(`Role "${name}" deleted successfully`);
    showDeleteConfirm.value = false;
    deletingRole.value = null;
    const refreshed = await roleService.fetchRoles();
    roles.value = refreshed;
    buildMatrix(refreshed);
  } catch (err: unknown) {
    const message = err instanceof Error ? err.message : (err as Record<string, unknown>)?.message as string || "Failed to delete role";
    showToast(message, "error");
  } finally {
    deleteSubmitting.value = false;
  }
}

const GROUP_ACCENT_COLORS: Record<string, string> = {
  Dashboard: "#6366f1",
  Authentication: "#64748b",
  "User Management": "#a855f7",
  "Role & Permission Management": "#d97706",
  "Partner Organization Management": "#10b981",
  "Contact Person Management": "#14b8a6",
  "Partnership Categories": "#ec4899",
  "Agreement Categories": "#f97316",
  "MoU / Agreement Management": "#3b82f6",
  "Meeting Management": "#06b6d4",
  "Follow-up Activities": "#f43f5e",
  "Follow-Up Management": "#8b5cf6",
  "Partnership Outcomes": "#10b981",
  "Supporting Documents": "#78716c",
  Reports: "#0ea5e9",
  Notifications: "#eab308",
  "System Settings": "#ef4444",
};

function groupAccentColor(group: string | number): string {
  return GROUP_ACCENT_COLORS[String(group)] || "#94a3b8";
}

const GROUP_TITLE_COLORS: Record<string, string> = {
  Dashboard: "text-indigo-700",
  Authentication: "text-slate-600",
  "User Management": "text-purple-700",
  "Role & Permission Management": "text-amber-700",
  "Partner Organization Management": "text-emerald-700",
  "Contact Person Management": "text-teal-700",
  "Partnership Categories": "text-pink-700",
  "Agreement Categories": "text-orange-700",
  "MoU / Agreement Management": "text-blue-700",
  "Meeting Management": "text-cyan-700",
  "Follow-up Activities": "text-rose-700",
  "Follow-Up Management": "text-violet-700",
  "Partnership Outcomes": "text-emerald-700",
  "Supporting Documents": "text-stone-600",
  Reports: "text-sky-700",
  Notifications: "text-yellow-700",
  "System Settings": "text-red-700",
};

function groupTitleColor(group: string | number): string {
  return GROUP_TITLE_COLORS[String(group)] || "text-slate-600";
}

onMounted(fetchData);
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: all 0.2s ease;
}
.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.dropdown-enter-active,
.dropdown-leave-active {
  transition: all 0.15s ease-out;
}
.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}

.scrollbar-thin::-webkit-scrollbar {
  height: 3px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 99px;
}
</style>
