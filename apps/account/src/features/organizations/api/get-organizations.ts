import type { AccountOrganization } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export async function getOrganizations(): Promise<
  readonly AccountOrganization[]
> {
  return (await apiClient.platform.organizations.list()).data
}
