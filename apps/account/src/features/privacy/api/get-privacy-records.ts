import type {
  DataSubjectRequest,
  DataRetentionRule,
  OffsetPage,
  PrivacyPreference,
} from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

/** The privacy choices of the signed-in account. */
export async function getPrivacyPreferences(): Promise<
  OffsetPage<PrivacyPreference>
> {
  return apiClient.privacy.preferences.list()
}

/** The data-subject requests of the signed-in account. */
export async function getDataSubjectRequests(): Promise<
  OffsetPage<DataSubjectRequest>
> {
  return apiClient.privacy.dataSubjectRequests.list()
}

/** How long each kind of data is kept. */
export async function getDataRetentionRules(): Promise<
  OffsetPage<DataRetentionRule>
> {
  return apiClient.privacy.dataRetention.list()
}
