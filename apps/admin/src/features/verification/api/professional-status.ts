import type { GovernanceReasonCode } from "@swastholink/api-client"
import { apiClient } from "@/lib/api/client"

export function suspendProfessional(
  id: string,
  version: number,
  reasonCode: GovernanceReasonCode
) {
  return apiClient.healthcareNetwork.professionals.suspend(id, {
    version,
    reasonCode,
  })
}

export function restoreProfessional(
  id: string,
  version: number,
  reasonCode: GovernanceReasonCode
) {
  return apiClient.healthcareNetwork.professionals.restore(id, {
    version,
    reasonCode,
  })
}
