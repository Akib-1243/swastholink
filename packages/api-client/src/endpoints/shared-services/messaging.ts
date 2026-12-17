import {
  assertIdentifier,
  clampPageSize,
  type PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const MESSAGING_PATH = "/api/v1/shared-services/messaging"

export function createSharedMessagingEndpoints(transport: Transport) {
  return {
    /** The threads the signed-in account takes part in. */
    listThreads<T = unknown>(
      params: PagePaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(MESSAGING_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    /** One thread with the people on it and the messages sent. */
    getThread<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${MESSAGING_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },

    /** Starts a new thread with the first message in it. */
    createThread<
      TResponse = unknown,
      TInput = Readonly<Record<string, unknown>>,
    >(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(MESSAGING_PATH, {
        ...options,
        body: payload,
      })
    },

    /** Adds a message to a thread the account takes part in. */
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
        `${MESSAGING_PATH}/${encodeURIComponent(safeId)}/reply`,
        { ...options, body: payload }
      )
    },
  }
}
