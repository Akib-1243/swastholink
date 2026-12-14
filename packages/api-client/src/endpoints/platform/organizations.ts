import type { AccountOrganization, OffsetPage } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

export function createPlatformOrganizationsEndpoints(transport: Transport) {
  return {
    list(page = 1, perPage = 20): Promise<OffsetPage<AccountOrganization>> {
      return transport.get<OffsetPage<AccountOrganization>>(
        "/api/v1/platform/organizations",
        { query: { page, perPage } }
      )
    },
  }
}
