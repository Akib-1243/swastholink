import { apiClient } from "@/lib/api/client"

export function getUserRoles(id: string) {
  return apiClient.platform.governance.accountRoles(id)
}
