import "server-only"
import { ApiError } from "@swastholink/api-client"
import {
  isValidIdentifier,
  type PatientRecordDetails,
} from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export type HealthRecordResult =
  | { readonly status: "ok"; readonly record: PatientRecordDetails }
  | { readonly status: "not_found" }
  | { readonly status: "error" }

function isNotFoundError(error: unknown): boolean {
  if (error instanceof ApiError) {
    return error.status === 404
  }
  return (
    typeof error === "object" &&
    error !== null &&
    "status" in error &&
    error.status === 404
  )
}

export async function getHealthRecord(
  recordId: string
): Promise<HealthRecordResult> {
  if (!isValidIdentifier(recordId)) {
    return { status: "not_found" }
  }

  let patientId: string | null
  try {
    patientId = await getOwnPatientId()
  } catch {
    return { status: "error" }
  }

  if (patientId === null) {
    return { status: "error" }
  }

  try {
    const client = await createServerApiClient()
    const record = await client.clinical.records.getById(recordId)
    if (record.patientId !== patientId) {
      return { status: "not_found" }
    }
    return { status: "ok", record }
  } catch (error) {
    if (isNotFoundError(error)) {
      return { status: "not_found" }
    }
    return { status: "error" }
  }
}
