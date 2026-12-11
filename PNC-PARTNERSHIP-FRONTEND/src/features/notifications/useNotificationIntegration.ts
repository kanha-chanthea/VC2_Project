import { onMounted, onUnmounted } from 'vue'
import { createRealtime, destroyRealtime } from '../../services/realtime'
import { useNotificationStore } from './store'
import { useAgreementNotifications } from './useAgreementNotifications'
import { playNotificationSound } from './useNotificationSound'
import { showAlertToast } from './alertIcons'

export function useNotificationIntegration() {
  const notificationStore = useNotificationStore()
  let pollingTimer: ReturnType<typeof setInterval> | null = null
  const cleanupFns: Array<() => void> = []
  let previousUnreadCount = 0

  function runAgreementScan(): void {
    const { scanAgreements } = useAgreementNotifications()
    const result = scanAgreements()
    if (result.expiringSoon > 0 || result.expired > 0) {
      notificationStore.fetchUnreadCount()
    }
  }

  function initialize(): void {
    notificationStore.fetchUnreadCount()
    notificationStore.fetchNotifications()
    runAgreementScan()

    const realtime = createRealtime({ enabled: false })

    const cleanupPartnerCreated = realtime.on('partner:created', (data: any) => {
      const partnerName = data?.partner_name || data?.name || 'A new partner'
      notificationStore.addLocalNotification({
        type: 'partner_registered',
        title: 'New Partner Registered',
        message: `${partnerName} has registered as a new partner.`,
      })
      showAlertToast(
        'partner_registered',
        'New Partner Registered',
        `${partnerName} has registered as a new partner.`,
      )
    })
    cleanupFns.push(cleanupPartnerCreated)

    const cleanupAgreementCreated = realtime.on('agreement:created', () => {
      runAgreementScan()
    })
    cleanupFns.push(cleanupAgreementCreated)

    const cleanupAgreementUpdated = realtime.on('agreement:updated', () => {
      runAgreementScan()
    })
    cleanupFns.push(cleanupAgreementUpdated)

    const cleanupContactCreated = realtime.on('contact:created', () => {})
    cleanupFns.push(cleanupContactCreated)

    pollingTimer = setInterval(() => {
      const before = notificationStore.unreadCount
      notificationStore.fetchUnreadCount()
      notificationStore.fetchNotifications()
      runAgreementScan()
      const after = notificationStore.unreadCount
      if (after > before && after > previousUnreadCount) {
        showAlertToast(
          'partner_registered',
          'New Notification',
          `You have ${after} unread notification${after !== 1 ? 's' : ''}.`,
        )
        playNotificationSound('partner_registered')
      }
      previousUnreadCount = after
    }, 15000)
  }

  function destroy(): void {
    cleanupFns.forEach(fn => fn())
    if (pollingTimer) {
      clearInterval(pollingTimer)
      pollingTimer = null
    }
    destroyRealtime()
  }

  return { initialize, destroy }
}

export function useNotificationIntegrationOnMount(): void {
  const { initialize, destroy } = useNotificationIntegration()

  onMounted(() => {
    initialize()
  })

  onUnmounted(() => {
    destroy()
  })
}
