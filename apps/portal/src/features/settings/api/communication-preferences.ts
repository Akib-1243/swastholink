import type {
  CommunicationPreference,
  OffsetPage,
  SetCommunicationPreferenceRequest,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The choices the signed-in person has made. Missing ones use the defaults. */
export function getCommunicationPreferences(): Promise<
  OffsetPage<CommunicationPreference>
> {
  return apiClient.sharedServices.communication.list({ perPage: 50 })
}

/** Turns one channel of one category on or off. */
export function setCommunicationPreference(
  body: SetCommunicationPreferenceRequest
): Promise<CommunicationPreference> {
  return apiClient.sharedServices.communication.set(body)
}
