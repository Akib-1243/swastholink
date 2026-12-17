import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import {
  parseClinicalEntryDetail,
  type ClinicalEntryKind,
} from "../schemas/clinical-entry-detail"

/**
 * Reads one clinical entry for the signed-in patient. A patient with no
 * profile has nothing to read, so the page shows its empty state.
 */
export async function getClinicalEntry(
  kind: ClinicalEntryKind,
  id: string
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

  return endpoint.getById(id, {
    validate: (payload) => parseClinicalEntryDetail(payload, kind),
  })
}
