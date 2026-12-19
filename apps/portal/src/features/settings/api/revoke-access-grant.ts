import { apiClient } from "@/lib/api/client"

/** Withdraws a grant. The server stops access at once and keeps the history. */
export function revokeAccessGrant(id: string) {
  return apiClient.privacy.accessGrants.revoke(id)
}
