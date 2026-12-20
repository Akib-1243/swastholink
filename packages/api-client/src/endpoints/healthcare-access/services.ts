import type {
  HealthcareService,
  HealthcareServiceDetailsInput,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createCatalogEndpoints } from "../catalog"

export function createHealthcareServicesEndpoints(transport: Transport) {
  return createCatalogEndpoints<
    HealthcareService,
    HealthcareServiceDetailsInput
  >(transport, "/api/v1/service-catalog")
}
