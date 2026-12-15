import { apiClient } from "@/lib/api/client"

export function getOrganizations(page: number) {
  return apiClient.platform.governance.organizations(page)
}
