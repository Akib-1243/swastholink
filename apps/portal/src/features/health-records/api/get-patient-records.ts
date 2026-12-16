import "server-only"
import type {
  ClinicalRecordKind,
  OffsetPage,
  PatientRecord,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { RECORDS_PER_PAGE } from "../utils/record-display"

export type PatientRecordsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<PatientRecord> }
  | { readonly status: "error" }

export async function getPatientRecords(params: {
  recordKind?: ClinicalRecordKind
  page: number
  perPage?: number
}): Promise<PatientRecordsResult> {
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
      perPage: params.perPage ?? RECORDS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
