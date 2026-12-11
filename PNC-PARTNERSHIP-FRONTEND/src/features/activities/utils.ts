/**
 * Returns a date 3 months from now, set to the end of that day.
 */
function threeMonthsFromNow(): Date {
  const d = new Date()
  d.setMonth(d.getMonth() + 3)
  d.setHours(23, 59, 59, 999)
  return d
}

/**
 * Computes the display status for a partner, taking into account
 * their end_date to determine if they are Expiring or Expired.
 */
export function displayStatus(partner: { status: string; end_date?: string | null }): string {
  if (!partner.end_date) return partner.status
  const end = new Date(partner.end_date)
  if (isNaN(end.getTime())) return partner.status
  const now = new Date()
  if (end < now) return 'Expired'
  if (end <= threeMonthsFromNow()) return 'Expiring'
  return partner.status
}
