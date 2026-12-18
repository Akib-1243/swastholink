import type { PreventiveHealthPlan } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The patient declines a preventive plan their care team suggested. */
export function declinePreventivePlan(
  id: string,
  version: number
): Promise<PreventiveHealthPlan> {
  return apiClient.personalHealth.preventive.decline(id, version)
}
