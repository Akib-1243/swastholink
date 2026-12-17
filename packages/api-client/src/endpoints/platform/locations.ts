import type { OrganizationLocation } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader } from "../resource"

const BASE_PATH = "/api/v1/platform/locations"

export function createPlatformLocationsEndpoints(transport: Transport) {
  return {
    ...createResourceReader<
      OrganizationLocation,
      {
        organizationId?: string
        facilityId?: string
        status?: OrganizationLocation["status"]
        search?: string
      }
    >(transport, BASE_PATH),
  }
}
