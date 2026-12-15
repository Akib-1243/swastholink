import { apiClient } from "@/lib/api/client"

export function getAccounts(page: number) {
  return apiClient.platform.governance.accounts(page)
}
