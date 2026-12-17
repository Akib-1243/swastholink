import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  PrivacyPreference,
  PrivacyPreferenceKey,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/privacy/privacy-preferences"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * The privacy choices of the signed-in account.
 *
 * The owner is always the signed-in account, so no body names it.
 */
export function createPrivacyPreferenceEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & { preferenceKey?: PrivacyPreferenceKey } = {}
    ): Promise<OffsetPage<PrivacyPreference>> {
      return transport.get<OffsetPage<PrivacyPreference>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<PrivacyPreference> {
      return transport.get<PrivacyPreference>(path(id))
    },

    /** Sets one choice. Setting the same key again changes the choice. */
    create(body: {
      preferenceKey: PrivacyPreferenceKey
      enabled?: boolean
    }): Promise<PrivacyPreference> {
      return transport.post<PrivacyPreference>(BASE_PATH, { body })
    },

    /** Turns one choice on or off. */
    update(
      id: string,
      body: { enabled: boolean; expectedVersion?: number }
    ): Promise<PrivacyPreference> {
      return transport.patch<PrivacyPreference>(path(id), { body })
    },
  }
}
