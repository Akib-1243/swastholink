import type { PrivacyAccessGrant, PrivacyAccessGrantPage } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The access the signed-in patient granted to other people, with the counts. */
export async function getAccessGrants(): Promise<PrivacyAccessGrantPage> {
  return apiClient.privacy.accessGrants.list()
}

/** One access grant of the signed-in patient. */
export async function getAccessGrant(id: string): Promise<PrivacyAccessGrant> {
  return apiClient.privacy.accessGrants.getById(id)
}
