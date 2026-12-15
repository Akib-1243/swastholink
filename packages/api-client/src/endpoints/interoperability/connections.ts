import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  ActivatedSystemConnection,
  OffsetPage,
  PagePaginationParams,
  SystemConnection,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/system-connections"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createInteropConnectionsEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        workspaceId?: string
        externalSystemId?: string
      } = {}
    ): Promise<OffsetPage<SystemConnection>> {
      return transport.get<OffsetPage<SystemConnection>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<SystemConnection> {
      return transport.get<SystemConnection>(path(id))
    },

    create(body: {
      externalSystemId: string
      allowedDirection: "inbound"
    }): Promise<SystemConnection> {
      return transport.post<SystemConnection>(BASE_PATH, { body })
    },

    activate(id: string): Promise<ActivatedSystemConnection> {
      return transport.post<ActivatedSystemConnection>(`${path(id)}/activate`)
    },

    revoke(id: string): Promise<SystemConnection> {
      return transport.post<SystemConnection>(`${path(id)}/revoke`)
    },
  }
}
