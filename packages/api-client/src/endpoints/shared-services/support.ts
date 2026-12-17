import {
  assertIdentifier,
  clampPageSize,
  type PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const SUPPORT_PATH = "/api/v1/shared-services/support"

export function createSharedSupportEndpoints(transport: Transport) {
  return {
    /** The support tickets the signed-in account raised. */
    listTickets<T = unknown>(
      params: PagePaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(SUPPORT_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    /** One ticket with the messages on it. */
    getTicket<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${SUPPORT_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    /** Raises a new ticket. */
    createTicket<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(SUPPORT_PATH, {
        ...options,
        body: payload,
      })
    },

    /** Adds a message to a ticket the account raised. */
    reply<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.post<TResponse>(
        `${SUPPORT_PATH}/${encodeURIComponent(safeId)}/reply`,
        { ...options, body: payload }
      )
    },
  }
}
