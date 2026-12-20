import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import type { Prescription } from "../types/prescription"

export type PrescriptionResult =
  | { readonly status: "ok"; readonly result: Prescription }
  | { readonly status: "error" }

/** One of the signed-in patient's own prescriptions. */
export async function getPrescription(
  prescriptionId: string
): Promise<PrescriptionResult> {
  try {
    const patientId = await getOwnPatientId()
    if (patientId === null) {
      return { status: "error" }
    }

    const client = await createServerApiClient()
    const result =
      await client.medicationManagement.prescriptions.getById<Prescription>(
        prescriptionId
      )
    if (result.record.patientId !== patientId) {
      return { status: "error" }
    }
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
