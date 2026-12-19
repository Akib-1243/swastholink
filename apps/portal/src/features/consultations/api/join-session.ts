import { apiClient } from "@/lib/api/client"

/** Joins a scheduled or live session. The server checks who may join. */
export function joinSession(id: string) {
  return apiClient.careDelivery.telehealth.join(id)
}
