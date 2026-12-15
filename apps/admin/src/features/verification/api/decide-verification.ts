import type { VerificationRejectionReason } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function approveVerification(id: string) {
  return apiClient.platform.verification.approve(id, "verified_synthetic")
}

export function rejectVerification(
  id: string,
  reason: VerificationRejectionReason
) {
  return apiClient.platform.verification.reject(id, reason)
}
