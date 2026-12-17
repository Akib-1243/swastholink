import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import {
  parseClinicalEntryList,
  type ClinicalEntryKind,
} from "../schemas/clinical-entry-list"

const PER_PAGE = 20

/**
 * Lists one kind of clinical entry for the signed-in patient. A patient with no
 * profile has nothing to list, so the page shows its empty state.
 */
export async function getClinicalEntries(
  kind: ClinicalEntryKind,
  page: number
) {
  const patientId = await getOwnPatientId()
  if (patientId === null) return null

  const client = await createServerApiClient()
  const endpoint =
    kind === "condition"
      ? client.clinical.conditions
      : kind === "procedure"
        ? client.clinical.procedures
        : kind === "immunization"
          ? client.clinical.immunizations
          : client.clinical.carePlans

  return endpoint.list(
    { patientId, page, perPage: PER_PAGE },
    {
      validate: (payload) =>
        parseClinicalEntryList(payload, kind, page, PER_PAGE),
    }
  )
}
