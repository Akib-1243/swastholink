import "server-only"
import type { OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { PRESCRIPTIONS_PER_PAGE } from "../types/prescription"
import type { Prescription } from "../types/prescription"

export type PrescriptionsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Prescription> }
  | { readonly status: "error" }

/** The signed-in patient's own prescriptions. */
export async function getPrescriptions(params: {
  page: number
}): Promise<PrescriptionsResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result = await client.medicationManagement.prescriptions.list<
      OffsetPage<Prescription>
    >({
      patientId,
      page: params.page,
      perPage: PRESCRIPTIONS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
