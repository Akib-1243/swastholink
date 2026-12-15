import { apiClient } from "@/lib/api/client"

/** The API records that this activity was read. */
export function getAccountActivity(accountId: string, page: number) {
  return apiClient.platform.audit.forAccount(accountId, page)
}
