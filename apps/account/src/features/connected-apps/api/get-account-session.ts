import type { AccountSessionResponse } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The signed-in account, with the participations and workspaces the server allows. */
export function getAccountSession(): Promise<AccountSessionResponse> {
  return apiClient.platform.auth.session()
}
