import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  HealthcarePackage,
  Money,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/healthcare-packages"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/** Exactly one service or one test. */
export type PackageItemInput = { quantity?: number } & (
  { serviceId: string; testId?: never } | { testId: string; serviceId?: never }
)

export function createHealthcarePackagesEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        workspaceId?: string
        publicationStatus?: HealthcarePackage["publicationStatus"]
      } = {}
    ): Promise<OffsetPage<HealthcarePackage>> {
      return transport.get<OffsetPage<HealthcarePackage>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<HealthcarePackage> {
      return transport.get<HealthcarePackage>(path(id))
    },

    create(body: {
      workspaceId: string
      name: string
      price?: Money | null
      items: readonly PackageItemInput[]
    }): Promise<HealthcarePackage> {
      return transport.post<HealthcarePackage>(BASE_PATH, { body })
    },

    /** `items` replaces the whole list. Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        name?: string
        price?: Money | null
        items?: readonly PackageItemInput[]
        publicationStatus?: HealthcarePackage["publicationStatus"]
        version: number
      }
    ): Promise<HealthcarePackage> {
      return transport.patch<HealthcarePackage>(path(id), { body })
    },
  }
}
