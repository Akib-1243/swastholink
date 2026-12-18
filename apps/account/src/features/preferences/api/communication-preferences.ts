import type {
  CommunicationPreference,
  OffsetPage,
  SetCommunicationPreferenceRequest,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** Only the choices the signed-in account made. Missing choices use server defaults. */
export async function getCommunicationPreferences(): Promise<
  OffsetPage<CommunicationPreference>
> {
  return apiClient.sharedServices.communication.list({ page: 1, perPage: 100 })
}

/** Replaces the earlier choice for the same category and channel. */
export async function setCommunicationPreference(
  body: SetCommunicationPreferenceRequest
): Promise<CommunicationPreference> {
  return apiClient.sharedServices.communication.set(body)
}
