import "server-only"
import type { FamilyMember, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { FAMILY_MEMBERS_PER_PAGE } from "../utils/family-display"

export type FamilyMembersResult =
  | { readonly status: "ok"; readonly result: OffsetPage<FamilyMember> }
  | { readonly status: "error" }

/** The signed-in patient's own family members. */
export async function getFamilyMembers(params: {
  page: number
}): Promise<FamilyMembersResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.personalHealth.family.listMembers<
      OffsetPage<FamilyMember>
    >({
      page: params.page,
      perPage: FAMILY_MEMBERS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
