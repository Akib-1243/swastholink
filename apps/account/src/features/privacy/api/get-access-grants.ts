import type { OffsetPage, PatientAccessGrant } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The access the signed-in patient granted to other people, with the counts. */
export async function getAccessGrants(): Promise<
  OffsetPage<PatientAccessGrant>
> {
  return apiClient.privacy.accessGrants.list()
}

/** One access grant of the signed-in patient. */
export async function getAccessGrant(id: string): Promise<PatientAccessGrant> {
  return apiClient.privacy.accessGrants.getById(id)
}
