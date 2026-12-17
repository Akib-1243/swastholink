import type { OrganizationLocation } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"
import { createResourceReader, resourcePath } from "../resource"

const BASE_PATH = "/api/v1/platform/locations"

export type CreateLocationPayload = {
  readonly organizationId: string
  readonly facilityId?: string | null
  readonly name: string
  readonly areaId?: string | null
  readonly addressLine?: string | null
  readonly latitude?: number | null
  readonly longitude?: number | null
}

export type UpdateLocationPayload = {
  readonly organizationId?: string
  readonly facilityId?: string | null
  readonly name?: string
  readonly areaId?: string | null
  readonly addressLine?: string | null
  readonly latitude?: number | null
  readonly longitude?: number | null
  readonly status?: OrganizationLocation["status"]
  /** The version the caller read. A stale version is refused with 409. */
  readonly version: number
}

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

    create(body: CreateLocationPayload): Promise<OrganizationLocation> {
      return transport.post<OrganizationLocation>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: UpdateLocationPayload
    ): Promise<OrganizationLocation> {
      return transport.patch<OrganizationLocation>(
        resourcePath(BASE_PATH, id),
        { body }
      )
    },
  }
}
