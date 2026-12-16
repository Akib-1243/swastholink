import type { Profession } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCatalogEndpoints } from "../catalog"

export function createNetworkProfessionsEndpoints(transport: Transport) {
  return createCatalogEndpoints<Profession, Pick<Profession, "regulatorCode">>(
    transport,
    "/api/v1/healthcare-network/professions"
  )
}
