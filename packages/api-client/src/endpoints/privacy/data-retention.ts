import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  DataRetentionRule,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/privacy/data-retention"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * How long each kind of data is kept.
 *
 * A retention rule is policy, not personal data, so every signed-in account
 * reads the same rules. The registry also lists a review action, but it names
 * no reviewer role, so there is no call for it here.
 */
export function createPrivacyDataRetentionEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & { scope?: string } = {}
    ): Promise<OffsetPage<DataRetentionRule>> {
      return transport.get<OffsetPage<DataRetentionRule>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<DataRetentionRule> {
      return transport.get<DataRetentionRule>(path(id))
    },
  }
}
