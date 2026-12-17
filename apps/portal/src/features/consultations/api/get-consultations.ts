import "server-only"
import type { Consultation, OffsetPage } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"
import { CONSULTATIONS_PER_PAGE } from "../utils/consultation-display"

export type ConsultationsResult =
  | { readonly status: "ok"; readonly result: OffsetPage<Consultation> }
  | { readonly status: "error" }

/**
 * The signed-in user's own consultations. The backend derives who may see
 * them, so no patient ID is sent from here.
 */
export async function getConsultations(params: {
  page: number
  status?: string
}): Promise<ConsultationsResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.careDelivery.consultations.list<
      OffsetPage<Consultation>
    >({
      page: params.page,
      perPage: CONSULTATIONS_PER_PAGE,
    })
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
