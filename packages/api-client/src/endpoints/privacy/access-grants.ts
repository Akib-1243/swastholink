import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  AccessGrantStatus,
  PagePaginationParams,
  PrivacyAccessGrant,
  PrivacyAccessGrantPage,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/privacy/access-grants"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * The access the signed-in patient granted to other people.
 *
 * The registry approves list and read for this module. Creating and revoking
 * a grant stay with the consent module, so there are no write calls here.
 */
export function createPrivacyAccessGrantEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & { status?: AccessGrantStatus } = {}
    ): Promise<PrivacyAccessGrantPage> {
      return transport.get<PrivacyAccessGrantPage>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<PrivacyAccessGrant> {
      return transport.get<PrivacyAccessGrant>(path(id))
    },
  }
}
