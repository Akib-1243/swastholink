import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  ProfessionCode,
  Professional,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/professionals"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createNetworkProfessionalsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        search?: string
        professionCode?: ProfessionCode
        specialtyId?: string
      } = {}
    ): Promise<OffsetPage<Professional>> {
      return transport.get<OffsetPage<Professional>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<Professional> {
      return transport.get<Professional>(path(id))
    },

    create(body: {
      publicName: string
      professionCode: ProfessionCode
      specialtyIds?: readonly string[]
    }): Promise<Professional> {
      return transport.post<Professional>(BASE_PATH, { body })
    },

    /** Fails with 409 when `version` is not the current one. */
    update(
      id: string,
      body: {
        publicName?: string
        professionCode?: ProfessionCode
        specialtyIds?: readonly string[]
        version: number
      }
    ): Promise<Professional> {
      return transport.patch<Professional>(path(id), { body })
    },
  }
}
