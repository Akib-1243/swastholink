import type { AccountMembershipItem, OffsetPage } from "@swastholink/contracts"
import { createMembershipInputSchema } from "@swastholink/contracts/schemas/platform"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export type CreateMembershipPayload = {
  readonly workspaceId: string
  readonly userId: string
  readonly roleCode: string
}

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

    getById(id: string): Promise<AccountMembershipItem> {
      return transport.get<AccountMembershipItem>(
        `/api/v1/memberships/${encodeURIComponent(id)}`
      )
    },

    create(payload: CreateMembershipPayload): Promise<AccountMembershipItem> {
      const body = createMembershipInputSchema.parse(payload)

      return csrf.withCsrf((token) =>
        transport.post<AccountMembershipItem>("/api/v1/memberships", {
          headers: { "X-CSRF-TOKEN": token },
          body,
        })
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
