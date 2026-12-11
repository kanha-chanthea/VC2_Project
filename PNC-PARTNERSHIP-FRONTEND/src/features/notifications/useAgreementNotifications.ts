import { useAgreementStore } from '../agreements/store'
import { useNotificationStore } from './store'
import type { Agreement } from '../agreements/data/agreements'

export function useAgreementNotifications() {
  const agreementStore = useAgreementStore()
  const notificationStore = useNotificationStore()

  /**
   * Scan all loaded agreements and generate notifications for:
   * - Agreements that have expired (endDate is in the past)
   * - Agreements that are expiring soon (endDate within next 30 days)
   *
   * Skips agreements with status: Draft, Terminated, Renewed, or already Expired.
   * Skips agreements with no endDate.
   * Deduplicates automatically via the notification store.
   */
  function scanAgreements(): { expired: number; expiringSoon: number } {
    const now = new Date()
    // Reset to start of day for fair comparison
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())
    const thirtyDaysFromNow = new Date(today)
    thirtyDaysFromNow.setDate(thirtyDaysFromNow.getDate() + 30)
    // Set to end of day for inclusive comparison
    thirtyDaysFromNow.setHours(23, 59, 59, 999)

    const expiredAgreements: Agreement[] = []
    const expiringSoonAgreements: Agreement[] = []

    const skipStatuses = new Set(['Draft', 'Terminated', 'Renewed', 'Expired'])

    for (const agreement of agreementStore.agreements) {
      // Skip agreements with non-relevant statuses
      if (skipStatuses.has(agreement.status)) continue
      if (!agreement.endDate) continue

      const endDate = new Date(agreement.endDate)
      if (isNaN(endDate.getTime())) continue

      if (endDate < today) {
        // Agreement has expired
        expiredAgreements.push(agreement)
      } else if (endDate <= thirtyDaysFromNow) {
        // Agreement is expiring within 30 days
        expiringSoonAgreements.push(agreement)
      }
    }

    // Generate notifications for expired agreements
    for (const agreement of expiredAgreements) {
      notificationStore.addLocalNotification({
        type: 'agreement_expired',
        title: 'Agreement Expired',
        message: `${agreement.title} with ${agreement.partnerName} has expired. Action is required.`,
      })
    }

    // Generate notifications for expiring soon agreements
    for (const agreement of expiringSoonAgreements) {
      const endDate = new Date(agreement.endDate)
      const daysLeft = Math.ceil(
        (endDate.getTime() - now.getTime()) / (1000 * 60 * 60 * 24)
      )

      notificationStore.addLocalNotification({
        type: 'agreement_expiring',
        title: 'Agreement Expiring Soon',
        message: `${agreement.title} with ${agreement.partnerName} will expire in ${daysLeft} day${daysLeft !== 1 ? 's' : ''}. Please review and renew if needed.`,
      })
    }

    return {
      expired: expiredAgreements.length,
      expiringSoon: expiringSoonAgreements.length,
    }
  }

  return { scanAgreements }
}
