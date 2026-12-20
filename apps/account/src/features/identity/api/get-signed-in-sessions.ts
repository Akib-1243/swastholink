import type { AccountSessionSummary } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** Every place this account is signed in right now. */
export function getSignedInSessions(): Promise<
  readonly AccountSessionSummary[]
> {
  return apiClient.platform.auth.sessions()
}
