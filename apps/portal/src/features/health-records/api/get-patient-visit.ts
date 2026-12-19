import "server-only"
import type {
  ClinicalEntry,
  ClinicalEntryDetails,
  ClinicalNoteContent,
  EncounterState,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export type PatientVisitResult =
  | {
      readonly status: "ok"
      readonly encounter: ClinicalEntryDetails<EncounterState>
      readonly notes: readonly ClinicalEntry<ClinicalNoteContent>[]
    }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

/** Reads the signed-in patient's encounter and notes without exposing another patient's data. */
export async function getPatientVisit(
  encounterId: string
): Promise<PatientVisitResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "not_found" }
    }

    const client = await createServerApiClient()
    const [encounter, notes] = await Promise.all([
      client.clinical.encounters.getById(encounterId),
      client.clinical.notes.list({
        patientId,
        encounterId,
        page: 1,
        perPage: 100,
      }),
    ])
    if (encounter.record.patientId !== patientId) {
      return { status: "not_found" }
    }

    return { status: "ok", encounter, notes: notes.data }
  } catch {
    return { status: "error" }
  }
}
