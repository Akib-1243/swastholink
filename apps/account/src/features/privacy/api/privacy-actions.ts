import type {
  DataSubjectRequest,
  DataRequestType,
  PrivacyPreference,
  PrivacyPreferenceKey,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/**
 * Turns one privacy choice on or off.
 *
 * The owner is always the signed-in account, so the body names only the choice.
 */
export async function updatePrivacyPreference(
  id: string,
  enabled: boolean,
  version: number
): Promise<PrivacyPreference> {
  return apiClient.privacy.preferences.update(id, {
    enabled,
    version,
  })
}

/** Sets one choice that was never made before. */
export async function createPrivacyPreference(body: {
  preferenceKey: PrivacyPreferenceKey
  enabled: boolean
}): Promise<PrivacyPreference> {
  return apiClient.privacy.preferences.create(body)
}

/** Raises one request about the signed-in account's own data. */
export async function createDataSubjectRequest(body: {
  requestType: DataRequestType
  patientId?: string | null
  note?: string | null
}): Promise<DataSubjectRequest> {
  return apiClient.privacy.dataRequests.create({
    requestType: body.requestType,
    patientId: body.patientId,
    details: body.note,
  })
}
