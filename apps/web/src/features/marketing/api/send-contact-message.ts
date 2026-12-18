import type { SendContactMessageRequest } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** Public and rate limited to five messages an hour. No sign-in is needed. */
export async function sendContactMessage(body: SendContactMessageRequest) {
  return apiClient.sharedServices.support.sendContactMessage(body)
}
