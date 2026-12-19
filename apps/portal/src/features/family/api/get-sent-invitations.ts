import "server-only"
import type { OffsetPage, PatientDelegate } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export type SentInvitationsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<PatientDelegate> }
  | { readonly status: "error" }

/** Invitations the signed-in patient sent that nobody has answered yet. */
export async function getSentInvitations(
  page: number
): Promise<SentInvitationsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.personalHealth.family.listRelationships<
      OffsetPage<PatientDelegate>
    >({ page, perPage: 20, status: "pending" })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
