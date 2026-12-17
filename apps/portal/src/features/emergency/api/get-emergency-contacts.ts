import "server-only"
import type { FamilyMember, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { EMERGENCY_CONTACTS_PER_PAGE } from "../utils/emergency-display"

export type EmergencyContactsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<FamilyMember> }
  | { readonly status: "error" }

/** The contacts a clinician may reach when the patient cannot be reached. */
export async function getEmergencyContacts(params: {
  page: number
}): Promise<EmergencyContactsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.personalHealth.family.listMembers<
      OffsetPage<FamilyMember>
    >({
      emergency: true,
      page: params.page,
      perPage: EMERGENCY_CONTACTS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
