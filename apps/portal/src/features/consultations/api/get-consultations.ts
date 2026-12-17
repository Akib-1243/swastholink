import "server-only"
import type { Consultation, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { getOwnPatientId } from "@/lib/clinical/patient-context"
import { CONSULTATIONS_PER_PAGE } from "../utils/consultation-display"

type ConsultationListResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Consultation> }
  | { readonly status: "error" }

export async function getConsultations({
  page,
}: {
  readonly page: number
}): Promise<ConsultationListResult> {
  try {
    const patientId = await getOwnPatientId()
    if (!patientId) return { status: "error" }

    const client = await createServerApiClient()
    const result = await client.careDelivery.consultations.list({
      patientId,
      page,
      perPage: CONSULTATIONS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
