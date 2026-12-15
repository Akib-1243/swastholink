import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  OffsetPage,
  PagePaginationParams,
  SynchronizationRun,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/synchronizations"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

export function createInteropSynchronizationEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & { connectionId?: string } = {}
    ): Promise<OffsetPage<SynchronizationRun>> {
      return transport.get<OffsetPage<SynchronizationRun>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<SynchronizationRun> {
      return transport.get<SynchronizationRun>(path(id))
    },

    /** Returns a new run. The failed one stays as it was. */
    retry(id: string): Promise<SynchronizationRun> {
      return transport.post<SynchronizationRun>(`${path(id)}/retry`)
    },
  }
}
