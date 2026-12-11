import { defineStore } from "pinia";
import { ref, computed } from "vue";

export interface Toast {
  id: string;
  type: "success" | "error" | "warning" | "info" | "notification";
  message: string;
  duration?: number;
  // Rich notification fields (used when type === 'notification')
  notificationTitle?: string
  notificationMessage?: string
  notificationIcon?: string
  notificationType?: string
  notificationDotClass?: string
}

export const useAppStore = defineStore("app", () => {
  const sidebarOpen = ref(true);
  const sidebarMini = ref(false);
  const toasts = ref<Toast[]>([]);
  const globalLoading = ref(false);

  const isSidebarExpanded = computed(() => sidebarOpen.value && !sidebarMini.value);
  const sidebarWidth = computed(() => {
    if (!sidebarOpen.value) return 0;
    return sidebarMini.value ? 80 : 260;
  });

  function toggleSidebar(): void {
    sidebarOpen.value = !sidebarOpen.value;
  }

  function toggleSidebarMini(): void {
    sidebarMini.value = !sidebarMini.value;
  }

  function setSidebarOpen(open: boolean): void {
    sidebarOpen.value = open;
  }

  function addToast(toast: Omit<Toast, "id">): void {
    const id = `${Date.now()}-${Math.random().toString(36).slice(2, 9)}`;
    const newToast: Toast = { ...toast, id };
    toasts.value.push(newToast);
    const duration = toast.duration ?? 4000;
    setTimeout(() => removeToast(id), duration);
  }

  function addNotificationToast(opts: {
    title: string
    message: string
    notifType: string
    icon: string
    dotClass: string
  }): void {
    addToast({
      type: "notification",
      message: opts.title,
      duration: 5000,
      notificationTitle: opts.title,
      notificationMessage: opts.message,
      notificationIcon: opts.icon,
      notificationType: opts.notifType,
      notificationDotClass: opts.dotClass,
    })
  }

  function removeToast(id: string): void {
    toasts.value = toasts.value.filter((t) => t.id !== id);
  }

  function success(message: string): void {
    addToast({ type: "success", message });
  }

  function error(message: string): void {
    addToast({ type: "error", message });
  }

  function warning(message: string): void {
    addToast({ type: "warning", message });
  }

  function info(message: string): void {
    addToast({ type: "info", message });
  }

  return {
    sidebarOpen,
    sidebarMini,
    toasts,
    globalLoading,
    isSidebarExpanded,
    sidebarWidth,
    toggleSidebar,
    toggleSidebarMini,
    setSidebarOpen,
    addToast,
    addNotificationToast,
    removeToast,
    success,
    error,
    warning,
    info,
  };
});
