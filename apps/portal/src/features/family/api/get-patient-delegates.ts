import "server-only"
import type { OffsetPage, PatientDelegate } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { FAMILY_MEMBERS_PER_PAGE } from "../utils/family-display"

export type PatientDelegatesResult =
  | { readonly status: "ok"; readonly result: OffsetPage<PatientDelegate> }
  | { readonly status: "error" }

/** The people the signed-in patient allows to act for them. */
export async function getPatientDelegates(params: {
  page: number
}): Promise<PatientDelegatesResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.personalHealth.family.listRelationships<
      OffsetPage<PatientDelegate>
    >({
      page: params.page,
      perPage: FAMILY_MEMBERS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
