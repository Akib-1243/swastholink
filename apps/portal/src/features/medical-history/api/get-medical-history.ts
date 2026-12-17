import "server-only"
import type {
  ClinicalRecordKind,
  OffsetPage,
  PatientRecord,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { MEDICAL_HISTORY_PER_PAGE } from "../utils/medical-history-display"

export type MedicalHistoryResult =
  | { readonly status: "ok"; readonly result: OffsetPage<PatientRecord> }
  | { readonly status: "error" }

/**
 * The patient's own clinical entries, oldest first. Medical history reads as a
 * story, so the order is the opposite of the records list.
 */
export async function getMedicalHistory(params: {
  recordKind?: ClinicalRecordKind
  page: number
}): Promise<MedicalHistoryResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.clinical.records.list({
      patientId,
      recordKind: params.recordKind,
      page: params.page,
      perPage: MEDICAL_HISTORY_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
