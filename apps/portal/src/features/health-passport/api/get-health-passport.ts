import "server-only"
import type { HealthPassport } from "@swastholink/contracts"
import { ApiError } from "@swastholink/api-client"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"

export type HealthPassportResult =
  | { readonly status: "ok"; readonly result: HealthPassport }
  | { readonly status: "missing" }
  | { readonly status: "error" }

/**
 * The passport answers 404 until the patient has made one, so a missing
 * passport is reported apart from a failed request.
 */
export async function getHealthPassport(): Promise<HealthPassportResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.personalHealth.passport.get(patientId)
    return { status: "ok", result }
  } catch (error) {
    if (isNotFound(error)) {
      return { status: "missing" }
    }
    return { status: "error" }
  }
}

function isNotFound(error: unknown): boolean {
  return error instanceof ApiError && error.status === 404
}
