import type {
  PrivacyPreference,
  PrivacyPreferenceKey,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/privacy/privacy-preferences"

export function createPrivacyPreferencesEndpoints(transport: Transport) {
  return {
    ...createResourceReader<PrivacyPreference>(transport, BASE_PATH),

    create(body: {
      preferenceKey: PrivacyPreferenceKey
      enabled: boolean
    }): Promise<PrivacyPreference> {
      return transport.post<PrivacyPreference>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: { enabled: boolean; version: number }
    ): Promise<PrivacyPreference> {
      return transport.patch<PrivacyPreference>(resourcePath(BASE_PATH, id), {
        body,
      })
    },
  }
}
