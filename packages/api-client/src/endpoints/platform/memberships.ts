import type { AccountMembershipItem, OffsetPage } from "@swastholink/contracts"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export function createPlatformMembershipsEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    list(page = 1, perPage = 20): Promise<OffsetPage<AccountMembershipItem>> {
      return transport.get<OffsetPage<AccountMembershipItem>>(
        "/api/v1/memberships",
        { query: { page, perPage } }
      )
    },

    revoke(id: string, reasonCode: string): Promise<AccountMembershipItem> {
      return csrf.withCsrf((token) =>
        transport.post<AccountMembershipItem>(
          `/api/v1/memberships/${encodeURIComponent(id)}/revoke`,
          {
            headers: { "X-CSRF-TOKEN": token },
            body: { reasonCode },
          }
        )
      )
    },
  }
}
