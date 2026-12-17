import "server-only"
import type { Consultation } from "@swastholink/contracts"
import { createServerApiClient } from "@/lib/api/server"

export type ConsultationResult =
  | { readonly status: "ok"; readonly result: Consultation }
  | { readonly status: "error" }

/** One consultation. The backend refuses one that is not the caller's. */
export async function getConsultation(
  consultationId: string
): Promise<ConsultationResult> {
  try {
    const client = await createServerApiClient()
    const result = await client.careDelivery.consultations.getById<Consultation>(
      consultationId
    )
    return { status: "ok", result }
  } catch {
    return { status: "error" }
  }
}
