import {
  assertIdentifier,
  clampPageSize,
  type PagePaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const BASE_PATH = "/api/v1/shared-services/notifications"

export function createSharedNotificationsEndpoints(transport: Transport) {
  return {
    /** The notifications of the signed-in account. */
    list<T = unknown>(
      params: PagePaginationParams & { readonly unread?: boolean } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(BASE_PATH, {
        ...options,
        query: { ...params, perPage: clampPageSize(params.perPage) },
      })
    },

    getById<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(`${BASE_PATH}/${encodeURIComponent(safeId)}`, options)
    },

    /** Marks one notification as read. */
    markRead<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.post<T>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}/read`,
        options
      )
    },
  }
}
