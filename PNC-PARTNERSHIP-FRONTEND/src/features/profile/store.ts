import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { profileService, type Profile } from "./service";
import { useAuthStore } from "../../stores/auth";

export const useProfileStore = defineStore("profile", () => {
  const profile = ref<Profile | null>(null);
  const loading = ref(false);
  const saving = ref(false);
  const error = ref<string | null>(null);

  const fullName = computed(() => {
    if (!profile.value) return "";
    return `${profile.value.firstName} ${profile.value.lastName}`;
  });

  const initials = computed(() => {
    if (!profile.value) return "";
    const first = profile.value.firstName.charAt(0).toUpperCase();
    const last = profile.value.lastName.charAt(0).toUpperCase();
    return `${first}${last}`;
  });

  async function fetchProfile() {
    loading.value = true;
    error.value = null;
    try {
      profile.value = await profileService.getProfile();
    } catch (e) {
      error.value =
        e instanceof Error ? e.message : "Failed to load profile";
    } finally {
      loading.value = false;
    }
  }

  async function updateProfile(data: Partial<Profile>) {
    saving.value = true;
    error.value = null;
    try {
      const updated = await profileService.updateProfile(data);
      // Preserve avatar & cover if server response doesn't include them
      if (profile.value) {
        if (!updated.avatarUrl && profile.value.avatarUrl) {
          updated.avatarUrl = profile.value.avatarUrl;
        }
        if (!updated.coverUrl && profile.value.coverUrl) {
          updated.coverUrl = profile.value.coverUrl;
        }
      }
      profile.value = updated;
    } catch (e) {
      error.value =
        e instanceof Error ? e.message : "Failed to update profile";
      throw e;
    } finally {
      saving.value = false;
    }
  }

  async function uploadAvatar(file: File) {
    saving.value = true;
    error.value = null;
    try {
      const avatarUrl = await profileService.uploadAvatar(file);
      if (profile.value) {
        profile.value.avatarUrl = avatarUrl;
      }
      // Sync avatar to auth store so the navbar updates immediately
      const authStore = useAuthStore();
      if (authStore.user) {
        authStore.user.avatar_url = avatarUrl;
        localStorage.setItem("auth_user", JSON.stringify(authStore.user));
      }
    } catch (e) {
      error.value =
        e instanceof Error ? e.message : "Failed to upload avatar";
      throw e;
    } finally {
      saving.value = false;
    }
  }

  async function uploadCover(file: File) {
    saving.value = true;
    error.value = null;
    try {
      const coverUrl = await profileService.uploadCover(file);
      if (profile.value) {
        profile.value.coverUrl = coverUrl;
      }
    } catch (e) {
      error.value =
        e instanceof Error ? e.message : "Failed to upload cover photo";
      throw e;
    } finally {
      saving.value = false;
    }
  }

  async function changePassword(data: {
    currentPassword: string;
    newPassword: string;
  }) {
    saving.value = true;
    error.value = null;
    try {
      await profileService.changePassword(data);
    } catch (e) {
      error.value =
        e instanceof Error ? e.message : "Failed to change password";
      throw e;
    } finally {
      saving.value = false;
    }
  }

  return {
    profile,
    loading,
    saving,
    error,
    fullName,
    initials,
    fetchProfile,
    updateProfile,
    uploadAvatar,
    uploadCover,
    changePassword,
  };
});
