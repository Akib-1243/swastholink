import { clampPageSize } from "@swastholink/contracts"
import type { AccountOrganization, OffsetPage } from "@swastholink/contracts"
import { updateOrganizationInputSchema } from "@swastholink/contracts/schemas/platform"
import type { CsrfHelper } from "../../transport/csrf"
import type { Transport } from "../../transport/fetch"

export function createPlatformOrganizationsEndpoints(
  transport: Transport,
  csrf: CsrfHelper
) {
  return {
    list(page = 1, perPage = 20): Promise<OffsetPage<AccountOrganization>> {
      return transport.get<OffsetPage<AccountOrganization>>(
        "/api/v1/platform/organizations",
        { query: { page, perPage: clampPageSize(perPage) } }
      )
    },

    getById(id: string): Promise<AccountOrganization> {
      return transport.get<AccountOrganization>(
        `/api/v1/platform/organizations/${encodeURIComponent(id)}`
      )
    },

    update(id: string, name: string): Promise<AccountOrganization> {
      const body = updateOrganizationInputSchema.parse({ name })

      return csrf.withCsrf((token) =>
        transport.patch<AccountOrganization>(
          `/api/v1/platform/organizations/${encodeURIComponent(id)}`,
          {
            headers: { "X-CSRF-TOKEN": token },
            body,
          }
        )
      )
    },
  }
}
