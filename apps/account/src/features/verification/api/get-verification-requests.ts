import type { AccountVerificationRequest } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export async function getVerificationRequests(): Promise<
  readonly AccountVerificationRequest[]
> {
  return (await apiClient.platform.verification.list()).data
}
