import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  HealthcareFacility,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/healthcare-facilities"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkFacilitiesEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        district?: string
        healthcareOrganizationId?: string
      } = {}
    ): Promise<OffsetPage<HealthcareFacility>> {
      return transport.get<OffsetPage<HealthcareFacility>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<HealthcareFacility> {
      return transport.get<HealthcareFacility>(path(id))
    },

    create(body: {
      healthcareOrganizationId: string
      name: string
      district: string
      city?: string | null
      address?: string | null
    }): Promise<HealthcareFacility> {
      return transport.post<HealthcareFacility>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        name?: string
        district?: string
        city?: string | null
        address?: string | null
        status?: HealthcareFacility["status"]
        version: number
      }
    ): Promise<HealthcareFacility> {
      return transport.patch<HealthcareFacility>(path(id), { body })
    },
  }
}
