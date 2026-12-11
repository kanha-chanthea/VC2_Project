<template>
    <Teleport to="body">
        <Transition name="modal">
            <div v-if="show" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="handleClose"></div>
                <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh] animate-in">
                    <div class="shrink-0 rounded-t-2xl px-6 py-5 bg-blue-600">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-white font-semibold text-lg">Add user</h3>
                            </div>
                            <button @click="handleClose" title="Close"
                                class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 text-white transition-all duration-200">
                                ✕
                            </button>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto form-body-scroll">
                        <div class="p-6">
                          <form id="add-user-form" @submit.prevent="handleSubmit" novalidate class="space-y-5">
                            <div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            Full Name <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative group">
                                            <input v-model="form.fullName" type="text" placeholder="Enter full name"
                                                class="w-full pl-3 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all duration-200"
                                                :class="{ 'border-red-300 bg-red-50/30': errors.fullName }" />
                                        </div>
                                        <p v-if="errors.fullName" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            {{ errors.fullName }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            Email Address <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative group">
                                            <input v-model="form.email" type="email" placeholder="Enter email address"
                                                class="w-full pl-3 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all duration-200"
                                                :class="{ 'border-red-300 bg-red-50/30': errors.email }" />
                                        </div>
                                        <p v-if="errors.email" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            {{ errors.email }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            Phone Number <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative group">
                                            <input v-model="form.phone" type="tel" placeholder="Enter phone number"
                                                class="w-full pl-3 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all duration-200"
                                                :class="{ 'border-red-300 bg-red-50/30': errors.phone }" />
                                        </div>
                                        <p v-if="errors.phone" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            {{ errors.phone }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Security Section -->
                            <div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            Password <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative group">
                                            <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
                                                placeholder="Enter password"
                                                class="w-full pl-3 pr-20 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all duration-200"
                                                :class="{ 'border-red-300 bg-red-50/30': errors.password }" />
                                            <button type="button" @click="generatePassword" title="Generate password"
                                                class="absolute right-10 top-1/2 -translate-y-1/2 text-gray-400 hover:text-amber-500 transition-colors">
                                                <span class="material-symbols-outlined text-base">auto_fix_high</span>
                                            </button>
                                            <button type="button" @click="showPassword = !showPassword"
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors">
                                                <span class="material-symbols-outlined text-base">{{ showPassword ? 'visibility_off' : 'visibility' }}</span>
                                            </button>
                                        </div>
                                        <p v-if="errors.password" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            {{ errors.password }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Settings Section -->
                            <div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            Role <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative group">
                                            <select v-model="form.role"
                                                class="w-full pl-3 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all duration-200 appearance-none cursor-pointer"
                                                :class="{ 'border-red-300 bg-red-50/30': errors.role }">
                                                <option value="" disabled>Select role</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Partnership Officer">Partnership Officer</option>
                                                <option value="Manager">Manager</option>
                                            </select>
                                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none group-focus-within:text-blue-500 transition-colors duration-200">arrow_drop_down</span>
                                        </div>
                                        <p v-if="errors.role" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            {{ errors.role }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            Status <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative group">
                                            <select v-model="form.status"
                                                class="w-full pl-3 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 focus:bg-white transition-all duration-200 appearance-none cursor-pointer"
                                                :class="{ 'border-red-300 bg-red-50/30': errors.status }">
                                                <option value="" disabled>Select status</option>
                                                <option value="Active">Active</option>
                                                <option value="Inactive">Inactive</option>
                                            </select>
                                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none group-focus-within:text-blue-500 transition-colors duration-200">arrow_drop_down</span>
                                        </div>
                                        <p v-if="errors.status" class="mt-1.5 text-xs text-red-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                            </svg>
                                            {{ errors.status }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                          </form>
                        </div>
                    </div>
                    <!-- Footer -->
                    <div class="shrink-0 bg-white rounded-b-2xl px-6 py-4">
                      <div class="flex items-center justify-end gap-3">
                        <button type="button" @click="handleClose" title="Cancel"
                          class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-red-600 rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500/30 transition-all duration-200">
                          Cancel
                        </button>
                        <button type="submit" form="add-user-form" :disabled="saving" title="Create user"
                          class="px-6 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40 transition-all duration-200 shadow-md hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
                          {{ saving ? 'Saving...' : 'Create' }}
                        </button>
                      </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup lang="ts">
import { ref, reactive } from "vue";
import { useUsersStore } from "../store";

defineProps<{
    show: boolean
}>();

const emit = defineEmits<{
    close: []
    created: [userName: string]
}>();

const store = useUsersStore();
const saving = ref(false);

const showPassword = ref(false);

const form = reactive({
    fullName: "",
    email: "",
    phone: "",
    password: "",
    role: "",
    status: "",
});

const errors = reactive({
    fullName: "",
    email: "",
    phone: "",
    password: "",
    role: "",
    status: "",
});

function validateForm(): boolean {
    let valid = true;
    errors.fullName = "";
    errors.email = "";
    errors.phone = "";
    errors.password = "";
    errors.role = "";
    errors.status = "";

    if (!form.fullName.trim()) {
        errors.fullName = "Full name is required";
        valid = false;
    } else if (/[0-9]/.test(form.fullName.trim())) {
        errors.fullName = "Full name should not contain numbers";
        valid = false;
    }

    if (!form.email.trim()) {
        errors.email = "Email is required";
        valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
        errors.email = "Please enter a valid email address";
        valid = false;
    }

    if (!form.password) {
        errors.password = "Password is required";
        valid = false;
    } else if (form.password.length < 8) {
        errors.password = "Password must be at least 8 characters";
        valid = false;
    }

    if (!form.phone.trim()) {
        errors.phone = "Phone number is required";
        valid = false;
    } else if (!/^[\d\s\+\-\(\)]+$/.test(form.phone.trim())) {
        errors.phone = "Phone number can only contain digits and format characters (+, -, space)";
        valid = false;
    } else {
        const digits = form.phone.trim().replace(/\D/g, '');
        if (digits.length < 9 || digits.length > 10) {
            errors.phone = "Phone number must be 9 to 10 digits";
            valid = false;
        }
    }

    if (!form.role) {
        errors.role = "Please select a role";
        valid = false;
    }

    if (!form.status) {
        errors.status = "Please select a status";
        valid = false;
    }

    return valid;
}

function resetForm() {
    form.fullName = "";
    form.email = "";
    form.phone = "";
    form.password = "";
    form.role = "";
    form.status = "";
    showPassword.value = false;
    errors.fullName = "";
    errors.email = "";
    errors.phone = "";
    errors.password = "";
    errors.role = "";
    errors.status = "";
}

function handleClose() {
    resetForm();
    emit("close");
}

async function handleSubmit() {
    if (!validateForm()) return;
    saving.value = true;

    const userName = form.fullName.trim();

    try {
        await store.addUser({
            fullName: userName,
            email: form.email.trim(),
            phone: (form.phone || "").trim(),
            password: form.password,
            role: form.role || "Admin",
            status: (form.status as "Active" | "Inactive") || "Active",
        });

        resetForm();
        emit("created", userName);
        emit("close");
    } catch {
        // Error is displayed via store.error in the template
    } finally {
        saving.value = false;
    }
}

function generatePassword() {
    const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()";
    let password = "";
    for (let i = 0; i < 16; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    form.password = password;
    showPassword.value = true;
}
</script>

<style scoped>
.modal-enter-active {
    transition: opacity 0.2s ease-out;
}
.modal-leave-active {
    transition: opacity 0.15s ease-in;
}
.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-active .animate-in {
    animation: modalSlideIn 0.25s ease-out;
}
.modal-leave-active .animate-in {
    animation: modalSlideOut 0.15s ease-in;
}

@keyframes modalSlideIn {
    from {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
    to {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
}

@keyframes modalSlideOut {
    from {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
    to {
        transform: scale(0.95) translateY(10px);
        opacity: 0;
    }
}


</style>
