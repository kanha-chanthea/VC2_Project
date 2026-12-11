import { seedActivities } from "./activities"
import type { ActivityData } from "../api/activity.api"

export { seedActivities }

export type SeedActivity = (typeof seedActivities)[number]

/**
 * Returns a copy of the 10 seed activity records.
 * Useful for demo/testing when the API is unavailable.
 */
export function getSeedActivities(): ActivityData[] {
  return seedActivities.map((a) => ({ ...a }))
}
