import type { OrganizationTypeEntry } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCatalogEndpoints } from "../catalog"

export function createNetworkOrganizationTypesEndpoints(transport: Transport) {
  return createCatalogEndpoints<OrganizationTypeEntry>(
    transport,
    "/api/v1/healthcare-network/organization-types"
  )
}
