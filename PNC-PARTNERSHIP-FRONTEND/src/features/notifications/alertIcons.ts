import { useAppStore } from '../../stores/app'

/**
 * Alert icon metadata for notification toast popups.
 * Each entry maps a notification type to its SVG icon and dot color class.
 */
export const alertIcons: Record<string, { icon: string; dotClass: string }> = {
  partner_registered: {
    icon: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>',
    dotClass: 'bg-success',
  },
  agreement_expiring: {
    icon: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    dotClass: 'bg-warning',
  },
  agreement_expired: {
    icon: '<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg>',
    dotClass: 'bg-danger',
  },
}

/**
 * Show a rich notification toast popup using the alert icon map.
 *
 * @param notifType - The notification type key (e.g. 'partner_registered')
 * @param title     - Toast title
 * @param message   - Toast body message
 */
export function showAlertToast(
  notifType: string,
  title: string,
  message: string,
): void {
  const appStore = useAppStore()
  const meta = alertIcons[notifType]
  appStore.addNotificationToast({
    title,
    message,
    notifType,
    icon: meta?.icon || '',
    dotClass: meta?.dotClass || 'bg-info',
  })
}
