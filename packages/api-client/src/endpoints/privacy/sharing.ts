import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  CreatedRecordShare,
  OffsetPage,
  OpenedRecordShare,
  PagePaginationParams,
  RecordShare,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/record-shares"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createPrivacySharingEndpoints(transport: Transport) {
  return {
    /** The patient's own shares. */
    list(
      params: PagePaginationParams & { consentId?: string } = {}
    ): Promise<OffsetPage<RecordShare>> {
      return transport.get<OffsetPage<RecordShare>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<RecordShare> {
      return transport.get<RecordShare>(path(id))
    },

    create(body: {
      consentId: string
      recordIds: string[]
      expiresAt: string
    }): Promise<CreatedRecordShare> {
      return transport.post<CreatedRecordShare>(BASE_PATH, { body })
    },

    revoke(id: string): Promise<RecordShare> {
      return transport.post<RecordShare>(`${path(id)}/revoke`)
    },

    /** For the provider named in the consent. The token goes in the body, never in a URL. */
    resolve(token: string): Promise<OpenedRecordShare> {
      return transport.post<OpenedRecordShare>(`${BASE_PATH}/resolve`, {
        body: { token },
      })
    },
  }
}
