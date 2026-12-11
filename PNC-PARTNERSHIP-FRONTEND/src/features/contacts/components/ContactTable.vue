<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gradient-to-r from-blue-50 to-indigo-50/80 border-b border-blue-100">
            <th class="text-left px-6 py-4 text-sm font-semibold  text-blue-700">Name</th>
            <th class="text-left px-6 py-4 text-sm font-semibold  text-blue-700">Partner</th>
            <th class="text-left px-6 py-4 text-sm font-semibold  text-blue-700 hidden md:table-cell">Position</th>
            <th class="text-left px-6 py-4 text-sm font-semibold  text-blue-700 hidden lg:table-cell">Email</th>
            <th class="text-left px-6 py-4 text-sm font-semibold  text-blue-700 hidden lg:table-cell">Phone</th>
            <th class="text-center px-6 py-4 text-sm font-semibold  text-blue-700">Priority</th>
            <th class="text-center px-6 py-4 text-sm font-semibold  text-blue-700">Status</th>
            <th class="text-right px-6 py-4 text-sm font-semibold  text-blue-700">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
          <tr
            v-for="(contact, idx) in contacts"
            :key="contact.id"
            class="group hover:bg-gray-50/80 transition-colors duration-150"
          >
            <td class="px-6 py-4 max-w-[200px]">
              <div class="text-sm font-medium text-gray-800 truncate" :title="contact.full_name || 'Unnamed'">
                {{ contact.full_name || 'Unnamed' }}
              </div>
            </td>
            <td class="px-6 py-4 max-w-[180px]">
              <div class="text-sm font-medium text-gray-800 truncate" :title="contact.partner?.partner_name || ''">
                {{ contact.partner?.partner_name || "N/A" }}
              </div>
            </td>

            <!-- Position -->
            <td class="px-6 py-4 hidden md:table-cell">
              <span
                class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset transition-all duration-150"
                :class="getPositionBadgeClass(contact.position)"
              >
                {{ contact.position }}
              </span>
            </td>

            <!-- Email -->
            <td class="px-6 py-4 hidden lg:table-cell max-w-[180px]">
              <div class="text-sm text-gray-500 truncate" :title="contact.email">{{ contact.email }}</div>
            </td>            <!-- Phone -->
            <td class="px-6 py-4 hidden lg:table-cell max-w-[220px]">
              <div class="text-sm text-gray-500 font-mono" :title="contact.phone?.join(', ')">
                <template v-if="contact.phone?.length">
                  <div class="flex flex-col gap-0.5">
                    <span>{{ contact.phone[0] }}</span>
                    <span v-if="contact.phone[1]">{{ contact.phone[1] }}</span>
                  </div>
                  <span v-if="contact.phone.length > 2" class="text-xs text-gray-400">+{{ contact.phone.length - 2 }} more</span>
                </template>
                <span v-else>N/A</span>
              </div>
            </td>

            <!-- Primary -->
            <td class="px-6 py-4 text-center">
              <span
                v-if="contact.is_primary"
                class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-amber-50 text-amber-700 ring-1 ring-amber-600/20"
              >
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                Primary
              </span>
              <span v-else class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium bg-slate-50 text-slate-600 ring-1 ring-slate-500/20">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
                </svg>
                Secondary
              </span>
            </td>

            <!-- Status -->
            <td class="px-6 py-4 text-center">
              <div v-if="canEdit" class="relative inline-flex">
                <select
                  :value="contact.status || 'active'"
                  :disabled="updatingId === contact.id"
                  @change="handleStatusChange(contact, ($event.target as HTMLSelectElement).value)"
                  :class="[contact.status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-50 text-slate-600 ring-slate-500/20', updatingId === contact.id ? 'opacity-50 cursor-wait' : 'cursor-pointer']"
                  class="appearance-none inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm pr-7 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-blue-500/50 capitalize"
                >
                  <option value="active" class="text-xs font-medium">Active</option>
                  <option value="deactive" class="text-xs font-medium">Inactive</option>
                </select>
                <svg
                  class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 w-3 h-3 text-current opacity-60"
                  fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
              </div>
              <span
                v-else
                :class="contact.status === 'active' ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' : 'bg-slate-50 text-slate-600 ring-slate-500/20'"
                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium ring-1 ring-inset shadow-sm capitalize"
              >
                {{ contact.status || 'active' }}
              </span>
            </td>

            <!-- Actions -->
            <td class="px-6 py-4 text-right">
              <div class="relative inline-block text-left">
                <button
                  @click.stop="toggleMenu(contact.id, $event)"
                  class="w-8 h-8 rounded-lg inline-flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all"
                >
                  <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="5" r="1.5" />
                    <circle cx="12" cy="12" r="1.5" />
                    <circle cx="12" cy="19" r="1.5" />
                  </svg>
                </button>
                <Teleport to="body">
                  <div
                    v-if="openMenuId === contact.id"
                    @click.stop
                    :style="{ position: 'fixed', top: menuTop + 'px', left: menuLeft + 'px', zIndex: 9999 }"
                    class="w-44 rounded-xl bg-white border border-slate-200 shadow-lg py-1"
                  >
                    <button
                      @click="closeMenu(); onView(contact)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      </svg>
                      View Details
                    </button>
                    <button
                      v-if="canEdit"
                      @click="closeMenu(); onEdit(contact)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                      </svg>
                      Edit
                    </button>
                    <button
                      v-if="canDelete"
                      @click="closeMenu(); onDelete(contact)"
                      class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors text-left"
                    >
                      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                      </svg>
                      Delete
                    </button>
                  </div>
                </Teleport>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import { usePermissionStore } from "../../../stores/permission";
import { useContactStore } from "../store";
import type { ContactData } from "../../../services/types";

defineProps<{ contacts: ContactData[] }>();

const emit = defineEmits<{
  (e: "edit", contact: ContactData): void;
  (e: "delete", id: number): void;
  (e: "view", contact: ContactData): void;
}>();

const permissionStore = usePermissionStore();
const contactStore = useContactStore();
const canEdit = permissionStore.hasPermission('contact.update');
const canDelete = permissionStore.hasPermission('contact.delete');

const updatingId = ref<number | null>(null);

const handleStatusChange = async (contact: ContactData, newStatus: string) => {
  if (newStatus === contact.status) return;
  updatingId.value = contact.id;
  await contactStore.updateContact(contact.id, {
    partner_id: contact.partner_id,
    full_name: contact.full_name,
    position: contact.position,
    email: contact.email,
    phone: Array.isArray(contact.phone) ? [...contact.phone] : [contact.phone],
    is_primary: contact.is_primary,
    status: newStatus,
  });
  updatingId.value = null;
};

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

const positionColors = [
  { bg: 'bg-red-50', text: 'text-red-700', ring: 'ring-red-600/20' },
  { bg: 'bg-blue-50', text: 'text-blue-700', ring: 'ring-blue-600/20' },
  { bg: 'bg-emerald-50', text: 'text-emerald-700', ring: 'ring-emerald-600/20' },
  { bg: 'bg-violet-50', text: 'text-violet-700', ring: 'ring-violet-600/20' },
  { bg: 'bg-orange-50', text: 'text-orange-700', ring: 'ring-orange-600/20' },
  { bg: 'bg-teal-50', text: 'text-teal-700', ring: 'ring-teal-600/20' },
  { bg: 'bg-sky-50', text: 'text-sky-700', ring: 'ring-sky-600/20' },
  { bg: 'bg-rose-50', text: 'text-rose-700', ring: 'ring-rose-600/20' },
  { bg: 'bg-cyan-50', text: 'text-cyan-700', ring: 'ring-cyan-600/20' },
  { bg: 'bg-amber-50', text: 'text-amber-700', ring: 'ring-amber-600/20' },
  { bg: 'bg-indigo-50', text: 'text-indigo-700', ring: 'ring-indigo-600/20' },
  { bg: 'bg-lime-50', text: 'text-lime-700', ring: 'ring-lime-600/20' },
  { bg: 'bg-pink-50', text: 'text-pink-700', ring: 'ring-pink-600/20' },
  { bg: 'bg-yellow-50', text: 'text-yellow-700', ring: 'ring-yellow-600/20' },
  { bg: 'bg-fuchsia-50', text: 'text-fuchsia-700', ring: 'ring-fuchsia-600/20' },
  { bg: 'bg-green-50', text: 'text-green-700', ring: 'ring-green-600/20' },
];

function getPositionColor(position: string) {
  if (!position) return positionColors[0];
  let hash = 0;
  for (let i = 0; i < position.length; i++) {
    hash = position.charCodeAt(i) + ((hash << 5) - hash);
  }
  return positionColors[Math.abs(hash) % positionColors.length];
}

function getPositionBadgeClass(position: string) {
  const c = getPositionColor(position);
  return `${c.bg} ${c.text} ${c.ring}`;
}

const getInitials = (name: string): string => {
  return name
    .split(" ")
    .map((n) => n[0])
    .join("")
    .toUpperCase()
    .slice(0, 2);
};

const onView = (contact: ContactData) => {
  emit("view", contact);
};

const onEdit = (contact: ContactData) => {
  emit("edit", contact);
};

const onDelete = (contact: ContactData) => {
  emit("delete", contact.id);
};

</script>

<style scoped>
</style>
