import { apiClient } from "@/lib/api/client"

export function getOrganization(id: string) {
  return apiClient.platform.governance.organization(id)
}
