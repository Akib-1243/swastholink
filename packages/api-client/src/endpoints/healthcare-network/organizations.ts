import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  HealthcareOrganization,
  HealthcareOrganizationType,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/healthcare-organizations"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkOrganizationsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        organizationType?: HealthcareOrganizationType
        mine?: boolean
      } = {}
    ): Promise<OffsetPage<HealthcareOrganization>> {
      return transport.get<OffsetPage<HealthcareOrganization>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<HealthcareOrganization> {
      return transport.get<HealthcareOrganization>(path(id))
    },

    create(body: {
      organizationId: string
      organizationType: HealthcareOrganizationType
    }): Promise<HealthcareOrganization> {
      return transport.post<HealthcareOrganization>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        organizationType?: HealthcareOrganizationType
        summary?: string | null
        ambulanceAvailable?: boolean
        version: number
      }
    ): Promise<HealthcareOrganization> {
      return transport.patch<HealthcareOrganization>(path(id), { body })
    },
  }
}
