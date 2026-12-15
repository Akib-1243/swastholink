import type { Specialty } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCatalogEndpoints } from "../catalog"

export function createNetworkSpecialtiesEndpoints(transport: Transport) {
  return createCatalogEndpoints<Specialty>(transport, "/api/v1/specialties")
}
