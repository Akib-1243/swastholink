import type { AccountMembershipItem } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

export async function getMemberships(): Promise<
  readonly AccountMembershipItem[]
> {
  return (await apiClient.platform.memberships.list()).data
}
