import "server-only"
import { ApiError } from "@swastholink/api-client"
import type { FamilyMember } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export type FamilyMemberDetailResult =
  | { readonly status: "ok"; readonly result: FamilyMember }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

/** One member of the signed-in patient's own family list. */
export async function getFamilyMember(
  memberId: string
): Promise<FamilyMemberDetailResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) return { status: "error" }

    const client = await createServerApiClient()
    const result = await client.personalHealth.family.getMember<FamilyMember>(
      memberId
    )
    return result.patientId === patientId
      ? { status: "ok", result }
      : { status: "not_found" }
  } catch (error) {
    return error instanceof ApiError && error.status === 404
      ? { status: "not_found" }
      : { status: "error" }
  }
}
