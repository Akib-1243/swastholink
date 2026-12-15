import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  Specialty,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/specialties"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkSpecialtiesEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        status?: Specialty["status"]
      } = {}
    ): Promise<OffsetPage<Specialty>> {
      return transport.get<OffsetPage<Specialty>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<Specialty> {
      return transport.get<Specialty>(path(id))
    },

    create(body: {
      code: string
      name: string
      slug?: string
    }): Promise<Specialty> {
      return transport.post<Specialty>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        code?: string
        name?: string
        slug?: string
        status?: Specialty["status"]
        version: number
      }
    ): Promise<Specialty> {
      return transport.patch<Specialty>(path(id), { body })
    },
  }
}
