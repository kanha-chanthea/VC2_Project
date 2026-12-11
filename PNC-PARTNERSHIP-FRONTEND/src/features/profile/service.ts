import apiClient from "../../services/api";
import { getProfileImageUrl } from "./api/profile-image.api";

export { getProfileImageUrl };

export interface SocialLinks {
  facebook: string;
  github: string;
  linkedin: string;
  twitter: string;
  website: string;
}

export interface UserStats {
  totalProjects: number;
  completedTasks: number;
  followers: number;
  following: number;
  loginCount: number;
}

export interface Profile {
  id: string;
  firstName: string;
  lastName: string;
  username: string;
  email: string;
  phone: string;
  avatarUrl: string | null;
  coverUrl: string | null;
  department: string;
  role: string;
  joinedAt: string;
  dateOfBirth: string;
  gender: string;
  country: string;
  city: string;
  address: string;
  biography: string;
  status: "active" | "inactive";
  socialLinks: SocialLinks;
  stats: UserStats;
}

function mapProfile(raw: Record<string, unknown>): Profile {
  const user = (raw as any).user ?? raw;
  const roles = (raw as any).roles ?? [];
  const roleName = Array.isArray(roles) && roles.length > 0 ? roles[0] : (user.role?.name ?? "");

  // Resolve avatar URL from profile_images data if avatar_url is not directly provided
  let avatarUrl = (user.avatar_url as string) ?? null;
  if (!avatarUrl && Array.isArray(user.profile_images)) {
    const primary = user.profile_images.find(
      (img: any) => img.is_primary && !img.is_deleted
    );
    if (primary?.file_path) {
      avatarUrl = getProfileImageUrl(primary.file_path);
    }
  }

  return {
    id: String(user.id ?? ""),
    firstName: (user.name as string)?.split(" ")[0] ?? "",
    lastName: (user.name as string)?.split(" ").slice(1).join(" ") ?? "",
    username: (user.email as string)?.split("@")[0] ?? "",
    email: (user.email as string) ?? "",
    phone: (user.phone as string) ?? "",
    avatarUrl,
    coverUrl: (user.cover_url as string) ?? null,
    department: "",
    role: roleName,
    joinedAt: (user.created_at as string) ?? "",
    dateOfBirth: "",
    gender: "",
    country: "",
    city: "",
    address: (user.address as string) ?? "",
    biography: "",
    status: (user.is_active ?? 1) ? "active" : "inactive",
    socialLinks: { facebook: "", github: "", linkedin: "", twitter: "", website: "" },
    stats: { totalProjects: 0, completedTasks: 0, followers: 0, following: 0, loginCount: 0 },
  };
}

export const profileService = {
  async getProfile(): Promise<Profile> {
    const { data: response } = await apiClient.get("/profile");
    return mapProfile(response?.data ?? {});
  },

  async updateProfile(data: Partial<Profile>): Promise<Profile> {
    const { data: response } = await apiClient.put("/profile", {
      name: `${data.firstName ?? ""} ${data.lastName ?? ""}`.trim(),
      phone: data.phone,
      address: data.address,
    });
    return mapProfile(response?.data ?? {});
  },

  /**
   * Upload a profile image via the /profile/avatar endpoint.
   * The backend stores the file in the profile_images table.
   * Returns the full public URL of the uploaded image.
   */
  async uploadAvatar(file: File): Promise<string> {
    const formData = new FormData();
    formData.append("avatar", file);
    const { data: response } = await apiClient.post("/profile/avatar", formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });
    const result = response?.data ?? {};
    // Handle profile_images format: { id, file_path, original_name, ... }
    if (result.file_path) {
      return getProfileImageUrl(result.file_path as string);
    }
    // Fallback to legacy avatar_url format
    return (result.avatar_url as string) ?? "";
  },

  /**
   * Upload cover photo.
   */
  async uploadCover(file: File): Promise<string> {
    const formData = new FormData();
    formData.append("cover", file);
    const { data: response } = await apiClient.post("/profile/cover", formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });
    return (response?.data?.cover_url as string) ?? "";
  },

  async changePassword(data: { currentPassword: string; newPassword: string }): Promise<void> {
    await apiClient.post("/password/change", {
      current_password: data.currentPassword,
      new_password: data.newPassword,
      new_password_confirmation: data.newPassword,
    });
  },

  async fetchProfile(): Promise<Profile> {
    return this.getProfile();
  },
};
