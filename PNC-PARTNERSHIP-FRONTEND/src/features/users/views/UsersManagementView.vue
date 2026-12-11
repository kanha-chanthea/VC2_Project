<template>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=add" />
    <div class="users-management">
        <UserStatsCards :totalUsers="store.users.length" :activeUsers="store.activeUsers.length"
            :inactiveUsers="store.inactiveUsers.length" />

        <!-- Loading State -->
        <div v-if="store.loading" class="flex items-center justify-center py-12">
            <div class="flex flex-col items-center gap-3">
                <div class="w-8 h-8 border-4 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-sm text-gray-500">Loading users...</p>
            </div>
        </div>

        <!-- Error State -->
        <div v-else-if="store.error" class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            <div class="flex items-center gap-3">
                <span class="text-red-500 text-lg">⚠️</span>
                <div class="flex-1">
                    <p class="text-sm font-medium text-red-800">Failed to load users</p>
                    <p class="text-xs text-red-600 mt-0.5">{{ store.error }}</p>
                </div>
                <button @click="store.fetchUsers()"
                    class="px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 rounded-lg transition-colors">
                    Retry
                </button>
            </div>
        </div>

        <!-- Content (Toolbar + Table) -->
        <template v-if="!store.loading && !store.error">
            <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 mb-6">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-72 group">
                            <span
                                class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-slate-400 pointer-events-none transition-colors duration-200 group-focus-within:text-blue-500">search</span>
                            <input v-model="searchQuery" type="text" placeholder="Search users by name, email, phone "
                                class="w-78 pl-10 pr-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-300 transition-all duration-200 bg-white hover:border-slate-300" />
                        </div>
                        <div class="flex gap-3 w-full sm:w-auto">
                            <select v-model="roleFilter"
                                class="ml-6 w-42 flex-1 sm:flex-none px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-300 bg-white transition-all duration-200 hover:border-slate-300 cursor-pointer">
                                <option value="">All Roles</option>
                                <option value="Admin">Admin</option>
                                <option value="Partnership Officer">Partnership Officer</option>
                                <option value="Manager">Manager</option>
                            </select>
                            <select v-model="statusFilter"
                                class="flex-1 sm:flex-none px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-300 bg-white transition-all duration-200 hover:border-slate-300 cursor-pointer">
                                <option value="">All Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>                                    </select>
                        </div>
                        <!-- Cancel/Clear Filters -->
                        <button v-if="hasActiveFilters" @click="clearFilters"
                            class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 hover:border-red-300 transition-all duration-200 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Cancel
                        </button>
                    </div>
                    <button v-if="canCreateUsers" @click="showModal = true"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 transition-all duration-200 shadow-sm hover:shadow-md active:scale-[0.98]">
                        <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Add user</span>
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[650px]">
                        <thead>
                            <tr class="bg-gradient-to-r from-blue-50 to-indigo-50/80 border-b border-blue-100">
                                <th class="px-6 py-4 text-left text-sm font-semibold text-blue-700">ID</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold  text-blue-700">
                                    <button @click="toggleSort('fullName')"
                                        class="flex items-center gap-1 hover:text-slate-700 transition-colors">
                                        Full name
                                        <span v-if="sortField === 'fullName'" class="text-blue-500 text-xs ml-1">{{
                                            sortOrder === 'asc' ? '\u2191' : '\u2193' }}</span>
                                    </button>
                                </th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-blue-700">Email</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold  text-blue-700">Phone</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-blue-700">Role</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold  text-blue-700">Status</th>
                                <th class="text-center w-[10%] text-sm font-semibold  text-blue-700">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100/80">
                            <tr v-for="(user, index) in paginatedUsers" :key="user.id"
                                class="group transition-all duration-150"
                                :class="[index % 2 === 0 ? 'bg-white' : 'bg-slate-50/40', 'hover:bg-blue-50/40']">
                                <td class="px-6 py-4 text-sm text-slate-400 whitespace-nowrap">{{ index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-slate-900">{{ user.fullName }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 max-w-[180px] truncate"
                                    :title="user.email">{{ user.email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ user.phone || 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm"
                                        :class="roleBadgeClass(user.role)">
                                        {{ user.role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div v-if="canEditUsers" class="relative inline-flex">
                                        <select :value="user.status" :disabled="updatingId === user.id"
                                            @change="handleStatusChange(user, ($event.target as HTMLSelectElement).value)"
                                            :class="[user.status === 'Active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-red-600/20', updatingId === user.id ? 'opacity-50 cursor-wait' : 'cursor-pointer']"
                                            class="appearance-none inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm pr-7 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500/50">
                                            <option value="Active" class="text-xs font-medium">Active</option>
                                            <option value="Inactive" class="text-xs font-medium">Inactive</option>
                                        </select>
                                        <svg class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 w-3 h-3 text-current opacity-60"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </div>
                                    <span v-else
                                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm"
                                        :class="user.status === 'Active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-red-50 text-red-700 ring-red-600/20'">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                            :class="user.status === 'Active' ? 'bg-emerald-500' : 'bg-red-400'"></span>
                                        {{ user.status }}
                                    </span>
                                </td>
                                <td class="text-center py-4">
                                    <div class="relative inline-block text-left">
                                        <button @click.stop="toggleMenu(user.id, $event)"
                                            class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="5" r="1.5" />
                                                <circle cx="12" cy="12" r="1.5" />
                                                <circle cx="12" cy="19" r="1.5" />
                                            </svg>
                                        </button>
                                        <Teleport to="body">
                                            <div v-if="openMenuId === user.id" @click.stop
                                                :style="{ position: 'fixed', top: menuTop + 'px', left: menuLeft + 'px', zIndex: 9999 }"
                                                class="w-44 rounded-xl bg-white border border-slate-200 shadow-lg py-1">
                                                <button @click="closeMenu(); viewUser(user)"
                                                    class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left">
                                                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    View Details
                                                </button>
                                                <button v-if="canEditUsers" @click="closeMenu(); editUser(user)"
                                                    class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left">
                                                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                    Edit
                                                </button>
                                                <button v-if="canDeleteUsers" @click="closeMenu(); confirmDelete(user)"
                                                    class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </div>
                                        </Teleport>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="filteredUsers.length === 0">
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <p class="text-slate-500 text-sm font-medium">No users found</p>
                                        <p class="text-slate-400 text-xs">Try adjusting your search or filter criteria
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="filteredUsers.length >= 10"
                    class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-3 border-t border-slate-100 bg-slate-50/50">
                    <p class="text-sm text-gray-500">
                        Showing
                        <span class="font-semibold text-gray-700">{{
                            filteredUsers.length ? (page - 1) * pageSize + 1 : 0
                        }}</span>
                        <span class="mx-1">&ndash;</span>
                        <span class="font-semibold text-gray-700">{{
                            Math.min(page * pageSize, filteredUsers.length)
                        }}</span>
                        of
                        <span class="font-semibold text-gray-700">{{ filteredUsers.length }}</span>
                        users
                    </p>

                    <div class="flex items-center gap-3">
                        <!-- Per-page selector -->
                        <div class="flex items-center gap-2">
                            <label class="text-sm text-gray-500">Rows:</label>
                            <select :value="pageSize"
                                @change="pageSize = Number(($event.target as HTMLSelectElement).value); page = 1"
                                class="border border-gray-200 rounded-lg px-2.5 py-1.5 text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 cursor-pointer transition-all duration-200">
                                <option :value="10">10</option>
                                <option :value="25">25</option>
                                <option :value="50">50</option>
                                <option :value="100">100</option>
                            </select>
                        </div>

                        <!-- Page buttons -->
                        <div class="flex items-center gap-1">
                            <button :disabled="page <= 1" @click="page = Math.max(1, page - 1)"
                                class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
                                title="Previous page">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>

                            <template v-for="(p, i) in userPages" :key="i">
                                <span v-if="p === '...'" class="px-1.5 text-gray-400 text-sm select-none">...</span>
                                <button v-else @click="page = p"
                                    class="min-w-[36px] px-2.5 py-1.5 rounded-lg text-sm font-medium border transition-all duration-150"
                                    :class="p === page
                                        ? 'bg-blue-600 text-white border-blue-600 shadow-sm shadow-blue-200'
                                        : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50 hover:border-gray-300'
                                        ">
                                    {{ p }}
                                </button>
                            </template>

                            <button :disabled="page >= totalPages" @click="page = Math.min(totalPages, page + 1)"
                                class="px-2.5 py-1.5 rounded-lg text-sm border border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300 disabled:opacity-30 disabled:cursor-not-allowed transition-all duration-150"
                                title="Next page">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <AddUserModal :show="showModal" @close="onModalClose" @created="onUserCreated" />

        <EditUserModal :show="showEditModal" :user="editingUser" @close="onEditModalClose" @updated="onUserUpdated" />

        <!-- View User Detail Modal -->
        <Transition name="modal-fade">
            <div v-if="showViewModal && viewingUser"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
                @click="showViewModal = false">
                <Transition name="modal-scale">
                    <div v-if="showViewModal && viewingUser"
                        class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden" @click.stop>
                        <div class="px-6 pt-6 pb-4 border-b border-slate-100">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-bold text-slate-900">User Details</h3>
                                <button @click="showViewModal = false"
                                    class="p-1 rounded-lg hover:bg-slate-100 transition-colors">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="px-6 py-5 space-y-4">
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Name</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-sm font-medium text-slate-900">{{ viewingUser.fullName }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Email</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-sm text-slate-700 truncate" :title="viewingUser.email">{{
                                        viewingUser.email
                                    }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Phone</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-sm text-slate-700">{{ viewingUser.phone || 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Role</p>
                                </div>
                                <div class="col-span-2">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset"
                                        :class="roleBadgeClass(viewingUser.role)">{{ viewingUser.role }}</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Status</p>
                                </div>
                                <div class="col-span-2">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset"
                                        :class="statusToggleClass(viewingUser.status)">
                                        <span class="w-1.5 h-1.5 rounded-full"
                                            :class="viewingUser.status === 'Active' ? 'bg-emerald-500' : 'bg-red-400'" />
                                        {{ viewingUser.status }}
                                    </span>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">Created</p>
                                </div>
                                <div class="col-span-2">
                                    <p class="text-sm text-slate-700">{{ formatDate(viewingUser.createdAt) }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                            <button @click="showViewModal = false"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-xl hover:bg-red-700 transition-all duration-200">Close</button>
                        </div>
                    </div>
                </Transition>
            </div>
        </Transition>

        <!-- Delete Confirmation Modal -->
        <DeleteConfirmModal
          :show="deleteConfirmVisible"
          :user-name="deletingUser?.fullName || ''"
          @close="deleteConfirmVisible = false; deletingUser = null"
          @confirm="executeDelete"
        />

        <SuccessToast :show="showToast" :message="toastMessage" @close="showToast = false" />
    </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch } from "vue";
import { useUsersStore, type User } from "../store";
import UserStatsCards from "../components/UserStatsCards.vue";
import AddUserModal from "../components/AddUserModal.vue";
import EditUserModal from "../components/EditUserModal.vue";
import SuccessToast from "../components/SuccessToast.vue";
import DeleteConfirmModal from "../components/DeleteConfirmModal.vue";
import { usePermissionStore } from "../../../stores/permission";

const permissionStore = usePermissionStore();
const canCreateUsers = computed(() => permissionStore.hasPermission('user.create'));
const canEditUsers = computed(() => permissionStore.hasPermission('user.update'));
const canDeleteUsers = computed(() => permissionStore.hasPermission('user.delete'));

const store = useUsersStore();

const searchQuery = ref("");
const roleFilter = ref("");
const statusFilter = ref("");
const sortField = ref<"fullName" | "">("");
const sortOrder = ref<"asc" | "desc">("asc");
const page = ref(1);
const pageSize = ref(10);

onMounted(() => {
    store.fetchUsers();
});

const filteredUsers = computed(() => {
    let result = store.users;

    if (searchQuery.value) {
        const q = searchQuery.value.toLowerCase();
        result = result.filter(
            (u) =>
                u.fullName.toLowerCase().includes(q) ||
                u.email.toLowerCase().includes(q) ||
                (u.phone || 'N/A').toLowerCase().includes(q)
        );
    }

    if (roleFilter.value) {
        result = result.filter((u) => u.role === roleFilter.value);
    }

    if (statusFilter.value) {
        result = result.filter((u) => u.status === statusFilter.value);
    }

    const currentSortField = sortField.value;
    if (currentSortField) {
        result = [...result].sort((a, b) => {
            const aVal = a[currentSortField].toLowerCase();
            const bVal = b[currentSortField].toLowerCase();
            return sortOrder.value === "asc"
                ? aVal.localeCompare(bVal)
                : bVal.localeCompare(aVal);
        });
    }

    return result;
});

const paginatedUsers = computed(() => {
    const start = (page.value - 1) * pageSize.value;
    return filteredUsers.value.slice(start, start + pageSize.value);
});

const totalPages = computed(() => Math.max(1, Math.ceil(filteredUsers.value.length / pageSize.value)));

const userPages = computed(() => {
    const result: (number | "...")[] = [];
    const { value: currentPage } = page;
    const { value: lastPage } = totalPages;
    if (lastPage <= 7) {
        for (let i = 1; i <= lastPage; i++) result.push(i);
        return result;
    }
    result.push(1);
    if (currentPage > 3) result.push("...");
    const start = Math.max(2, currentPage - 1);
    const end = Math.min(lastPage - 1, currentPage + 1);
    for (let i = start; i <= end; i++) result.push(i);
    if (currentPage < lastPage - 2) result.push("...");
    result.push(lastPage);
    return result;
});

const hasActiveFilters = computed(() =>
  searchQuery.value || roleFilter.value || statusFilter.value
);

function clearFilters() {
  searchQuery.value = '';
  roleFilter.value = '';
  statusFilter.value = '';
  page.value = 1;
}

watch([searchQuery, roleFilter, statusFilter], () => { page.value = 1; });

function toggleSort(field: "fullName") {
    if (sortField.value === field) {
        sortOrder.value = sortOrder.value === "asc" ? "desc" : "asc";
    } else {
        sortField.value = field;
        sortOrder.value = "asc";
    }
}

function roleBadgeClass(role: string): string {
    const classes: Record<string, string> = {
        Admin: "bg-purple-50 text-purple-700 ring-purple-600/20",
        "Partnership Officer": "bg-cyan-50 text-cyan-700 ring-cyan-600/20",
        Manager: "bg-blue-50 text-blue-700 ring-blue-600/20",
    };
    return classes[role] || "bg-gray-50 text-gray-700 ring-gray-500/20";
}

function statusToggleClass(status: string): string {
    return status === "Active"
        ? "bg-emerald-50 text-emerald-700 ring-emerald-600/20"
        : "bg-red-50 text-red-700 ring-red-600/20";
}

const showModal = ref(false);
const showEditModal = ref(false);
const editingUser = ref<User | null>(null);
const showViewModal = ref(false);
const viewingUser = ref<User | null>(null);

function viewUser(user: User) {
    viewingUser.value = user;
    showViewModal.value = true;
}

function formatDate(date: string): string {
    if (!date) return 'N/A';
    const d = new Date(date);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

const updatingId = ref<number | null>(null);

async function handleStatusChange(user: User, newStatus: string) {
    if (newStatus === user.status) return;
    updatingId.value = user.id;
    try {
        await store.updateUser(user.id, {
            fullName: user.fullName,
            email: user.email,
            phone: user.phone,
            role: user.role,
            status: newStatus as "Active" | "Inactive",
        });
    } catch {
        showToastMessage(`Failed to update status for "${user.fullName}"`);
    } finally {
        updatingId.value = null;
    }
}

function editUser(user: User) {
    editingUser.value = user;
    showEditModal.value = true;
}

function onModalClose() {
    showModal.value = false;
}

function onEditModalClose() {
    showEditModal.value = false;
    editingUser.value = null;
}

const deleteConfirmVisible = ref(false);
const deletingUser = ref<Pick<User, 'id' | 'fullName'> | null>(null);

function confirmDelete(user: Pick<User, 'id' | 'fullName'>) {
    deletingUser.value = user;
    deleteConfirmVisible.value = true;
}

async function executeDelete() {
    if (!deletingUser.value) return;
    try {
        await store.deleteUser(deletingUser.value.id);
        searchQuery.value = '';
        showToastMessage(`User "${deletingUser.value.fullName}" has been deleted`);
    } catch {
        showToastMessage(`Failed to delete "${deletingUser.value.fullName}"`);
    } finally {
        deleteConfirmVisible.value = false;
        deletingUser.value = null;
    }
}

function onUserCreated(userName: string) {
    searchQuery.value = '';
    showToastMessage(`User "${userName}" has been created successfully`);
}

function onUserUpdated(userName: string) {
    searchQuery.value = '';
    showToastMessage(`User "${userName}" has been updated successfully`);
}

const openMenuId = ref<number | null>(null);
const menuTop = ref(0)
const menuLeft = ref(0)

const toggleMenu = (id: number, event?: MouseEvent) => {
    if (openMenuId.value === id) {
        openMenuId.value = null;
        return;
    }
    if (event) {
        const rect = (event.currentTarget as HTMLElement).getBoundingClientRect()
        menuTop.value = rect.bottom + 4
        menuLeft.value = rect.right - 176
    }
    openMenuId.value = id;
};

const closeMenu = () => {
    openMenuId.value = null;
};

onMounted(() => document.addEventListener('click', closeMenu))
onUnmounted(() => document.removeEventListener('click', closeMenu))

const showToast = ref(false);
const toastMessage = ref("");

function showToastMessage(message: string) {
    toastMessage.value = message;
    showToast.value = true;
    setTimeout(() => {
        showToast.value = false;
    }, 4000);
}
</script>

<style scoped>
.modal-fade-enter-active {
    transition: opacity 0.2s ease;
}

.modal-fade-leave-active {
    transition: opacity 0.15s ease;
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

.modal-scale-enter-active {
    transition: opacity 0.2s ease, transform 0.2s ease;
}

.modal-scale-leave-active {
    transition: opacity 0.15s ease, transform 0.15s ease;
}

.modal-scale-enter-from {
    opacity: 0;
    transform: scale(0.95) translateY(8px);
}

.modal-scale-leave-to {
    opacity: 0;
    transform: scale(0.95) translateY(8px);
}
</style>