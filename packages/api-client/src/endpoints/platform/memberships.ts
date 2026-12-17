import { clampPageSize } from "@swastholink/contracts"
import type {
  AccountMembershipItem,
  OffsetPage,
  WorkspaceInvitation,
} from "@swastholink/contracts"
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
        { query: { page, perPage: clampPageSize(perPage) } }
      )
    },

    getById(id: string): Promise<AccountMembershipItem> {
      return transport.get<AccountMembershipItem>(
        `/api/v1/memberships/${encodeURIComponent(id)}`
      )
    },

    /** The invitations addressed to the signed-in account. */
    listReceived(
      page = 1,
      perPage = 20
    ): Promise<OffsetPage<WorkspaceInvitation>> {
      return transport.get<OffsetPage<WorkspaceInvitation>>(
        "/api/v1/memberships/invitations/received",
        { query: { page, perPage: clampPageSize(perPage) } }
      )
    },

    create(
      payload: CreateMembershipPayload,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountMembershipItem> {
      const body = createMembershipInputSchema.parse(payload)

      return csrf.withCsrf((token) =>
        transport.post<AccountMembershipItem>("/api/v1/memberships", {
          idempotencyKey,
          headers: { "X-CSRF-TOKEN": token },
          body,
        })
      )
    },

    revoke(
      id: string,
      reasonCode: string,
      idempotencyKey: string = crypto.randomUUID()
    ): Promise<AccountMembershipItem> {
      return csrf.withCsrf((token) =>
        transport.post<AccountMembershipItem>(
          `/api/v1/memberships/${encodeURIComponent(id)}/revoke`,
          {
            idempotencyKey,
            headers: { "X-CSRF-TOKEN": token },
            body: { reasonCode },
          }
        )
      )
    },
  }
}
