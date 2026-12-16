import "server-only"
import { createServerApiClient } from "@/lib/api/server"
import { parseConsultationList } from "../schemas/consultation-list"

/** The backend must derive patient scope from the authenticated session; no client-selected patient ID. */
export async function getConsultations(page: number) {
  const perPage = 20
  const client = await createServerApiClient()
  const answer = await client.careDelivery.consultations.list({ page, perPage })
  return parseConsultationList(answer, page, perPage)
}
