import { apiClient } from "@/lib/api/client"
import type { SlotQuery } from "../schemas/slot-query"
import type { SlotPage } from "../types/slot"

/**
 * Open times of one professional on one day, from the public discovery API.
 * No sign-in is needed; booking itself happens in the patient portal.
 */
export function getSlots(query: SlotQuery) {
  return apiClient.transport.get<SlotPage>("/api/v1/discovery/slots", {
    query: {
      professionalId: query.professionalId,
      ...(query.date ? { date: query.date } : {}),
      ...(query.visitMode ? { visitMode: query.visitMode } : {}),
      perPage: 50,
    },
  })
}
