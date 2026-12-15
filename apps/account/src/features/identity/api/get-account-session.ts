import type { AccountSessionResponse } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export function getAccountSession(): Promise<AccountSessionResponse> {
  return apiClient.platform.auth.session()
}
