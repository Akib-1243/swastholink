import {
  assertIdentifier,
  clampPageSize,
  type CursorPaginationParams,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

const BASE_PATH = "/api/v1/analytics/dashboards"

export function createAnalyticsDashboardsEndpoints(transport: Transport) {
  return {
    workspace(workspaceId: string, signal?: AbortSignal) {
      return transport.get<{
        patients: number
        today: number | null
        pending: number | null
        completed: number
      }>("/api/v1/dashboards/workspace", {
        query: { workspaceId: assertIdentifier(workspaceId) },
        signal,
      })
    },
    list<T = unknown>(
      params: CursorPaginationParams = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(BASE_PATH, {
        ...options,
        query: {
          cursor: params.cursor,
          limit: clampPageSize(params.limit),
        },
      })
    },
    getById<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      const safeId = assertIdentifier(id)
      return transport.get<T>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },
    create<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(BASE_PATH, {
        ...options,
        body: payload,
      })
    },
    update<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.patch<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}`,
        {
          ...options,
          body: payload,
        }
      )
    },
    remove<TResponse = void>(
      id: string,
      options: TransportRequestOptions<TResponse> = {}
    ): Promise<TResponse> {
      const safeId = assertIdentifier(id)
      return transport.delete<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(safeId)}`,
        options
      )
    },
    /** The signed-in patient's own counts. */
    patient: <T = unknown>() => transport.get<T>("/api/v1/dashboards/patient"),
    /** The platform at a glance, for staff who may enter the admin app. */
    admin: <T = unknown>() => transport.get<T>("/api/v1/dashboards/admin"),
  }
}
