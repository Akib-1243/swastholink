import { assertIdentifier, clampPageSize } from "@swastholink/contracts"
import type {
  InboundMessage,
  InboundMessageChannel,
  InboundMessageStatus,
  OffsetPage,
  PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/interoperability/inbound-messages"

function path(id: string): string {
  return `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`
}

/**
 * Messages other systems sent in, and replaying those that failed (gap G-19).
 * The bundles themselves are sent by the other system with its own credential.
 */
export function createInteroperabilityInboundMessagesEndpoints(
  transport: Transport
) {
  return {
    list(
      params: PagePaginationParams & {
        connectionId?: string
        channel?: InboundMessageChannel
        status?: InboundMessageStatus
      } = {}
    ): Promise<OffsetPage<InboundMessage>> {
      return transport.get<OffsetPage<InboundMessage>>(BASE_PATH, {
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById(id: string): Promise<InboundMessage> {
      return transport.get<InboundMessage>(path(id))
    },

    /** Sends a failed message through the import again. Works while `replayable` is true. */
    replay(id: string): Promise<InboundMessage> {
      return transport.post<InboundMessage>(`${path(id)}/replay`)
    },
  }
}
