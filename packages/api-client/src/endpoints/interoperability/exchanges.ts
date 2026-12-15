import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  Exchange,
  ExchangeDetails,
  ExchangeStatus,
  OffsetPage,
  PagePaginationParams,
  TransformationOutcome,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/exchanges"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * Bundles themselves are sent by the other system with its own credential,
 * so this client has no call for that.
 */
export function createInteropExchangesEndpoints(transport: Transport) {
  return {
    list(
      params: PagePaginationParams & {
        connectionId?: string
        status?: ExchangeStatus
      } = {}
    ): Promise<OffsetPage<Exchange>> {
      return transport.get<OffsetPage<Exchange>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<ExchangeDetails> {
      return transport.get<ExchangeDetails>(path(id))
    },

    /** Works while `retryable` is true. Check `status` in the answer. */
    retry(id: string): Promise<ExchangeDetails> {
      return transport.post<ExchangeDetails>(`${path(id)}/retry`)
    },

    getTransformation(id: string): Promise<TransformationOutcome> {
      return transport.get<TransformationOutcome>(
        `/api/v1/transformations/${encodeURIComponent(assertIdentifier(id))}`
      )
    },
  }
}
