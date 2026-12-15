import type { AccountIdentity } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function getProfile(): Promise<AccountIdentity> {
  return apiClient.platform.identity.me()
}
