<template>
  <div class="relative">
    <div
      class="relative group cursor-pointer"
      @click="triggerFileInput"
      @dragover.prevent="isDragOver = true"
      @dragleave.prevent="isDragOver = false"
      @drop.prevent="handleDrop"
    >
      <!-- Avatar Display -->
      <div
        class="w-16 h-16 rounded-full overflow-hidden shadow-md transition-all duration-200 group-hover:ring-2 group-hover:ring-indigo-400"
        :class="{ 'ring-2 ring-indigo-400 scale-105': isDragOver }"
      >
        <img
          v-if="previewUrl"
          :src="previewUrl"
          alt="Profile avatar"
          class="w-full h-full object-cover"
        />
        <div
          v-else
          class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center"
        >
          <span class="text-sm font-bold text-white select-none">
            {{ profileStore.initials || '?' }}
          </span>
        </div>
      </div>

      <!-- Hover Overlay -->
      <div
        class="absolute inset-0 rounded-full bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200"
      >
        <div class="text-center text-white">
          <svg class="w-5 h-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <span class="text-[10px] font-medium leading-tight">Change Photo</span>
        </div>
      </div>
    </div>

    <input
      ref="fileInputRef"
      type="file"
      accept="image/*"
      class="hidden"
      @change="handleFileChange"
    />

    <!-- Upload Error Tooltip -->
    <div
      v-if="uploadError"
      class="absolute top-full mt-2 left-1/2 -translate-x-1/2 whitespace-nowrap px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-xs text-red-600 shadow-sm z-10"
    >
      {{ uploadError }}
    </div>

    <!-- Upload Spinner Overlay -->
    <div
      v-if="profileStore.saving && uploading"
      class="absolute inset-0 rounded-full bg-white/60 flex items-center justify-center z-10"
    >
      <svg class="animate-spin h-5 w-5 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
      </svg>
    </div>

    <!-- Remove Button (bottom-right badge) -->
    <button
      v-if="previewUrl && !uploading"
      type="button"
      class="absolute -bottom-0.5 -right-0.5 w-5 h-5 bg-white rounded-full shadow-sm border border-slate-200 flex items-center justify-center text-slate-400 hover:text-red-500 hover:border-red-200 transition-colors z-10"
      title="Remove photo"
      @click.stop="removeImage"
    >
      <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, onUnmounted } from "vue";
import { useProfileStore } from "../store";

const profileStore = useProfileStore();

const emit = defineEmits<{
  uploaded: [file: File];
}>();

const fileInputRef = ref<HTMLInputElement | null>(null);
const previewUrl = ref<string | null>(null);
const isDragOver = ref(false);
const uploading = ref(false);
const uploadError = ref<string | null>(null);

// Sync preview with store avatar URL when no local file is pending
watch(
  () => profileStore.profile?.avatarUrl,
  (url) => {
    if (!uploading.value) {
      previewUrl.value = url || null;
    }
  },
  { immediate: true }
);

function triggerFileInput() {
  fileInputRef.value?.click();
}

function handleDrop(e: DragEvent) {
  isDragOver.value = false;
  const file = e.dataTransfer?.files?.[0];
  if (file) processFile(file);
}

function handleFileChange(e: Event) {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (file) processFile(file);
  // Reset input so same file can be re-uploaded
  if (target) target.value = "";
}

function processFile(file: File) {
  uploadError.value = null;

  // Validate file type
  const allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
  if (!allowedTypes.includes(file.type)) {
    uploadError.value = "Please upload a JPG, PNG, GIF, or WebP image.";
    return;
  }

  // Validate file size (5MB max)
  if (file.size > 5 * 1024 * 1024) {
    uploadError.value = "Image must be less than 5MB.";
    return;
  }

  // Create preview
  const reader = new FileReader();
  reader.onload = (e) => {
    previewUrl.value = e.target?.result as string;
  };
  reader.readAsDataURL(file);

  uploading.value = true;
  emit("uploaded", file);
}

// Reset uploading state when store finishes saving
const unwatchSaving = watch(
  () => profileStore.saving,
  (isSaving) => {
    if (!isSaving && uploading.value) {
      uploading.value = false;
    }
  }
);

onUnmounted(() => {
  unwatchSaving();
});

async function removeImage() {
  previewUrl.value = null;
  uploadError.value = null;
  try {
    await profileStore.updateProfile({ avatarUrl: null });
  } catch {
    // Error handled in store
  }
}
</script>
