import { apiClient } from "@/lib/api/client"

export function getAuditEvents(page: number) {
  return apiClient.platform.audit.list(page)
}
