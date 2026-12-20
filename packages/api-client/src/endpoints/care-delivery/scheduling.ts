import { assertIdentifier } from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

// Contract-aligned client; the backend must enforce scope, consent and transitions.
// Response DTOs remain subject to backend implementation and validation.
const BASE_PATH = "/api/v1/schedules"

export function createCareSchedulingEndpoints(transport: Transport) {
  return {
    list<T = unknown>(
      params: {
        readonly workspaceId?: string
        readonly available?: boolean
        readonly day?: string
        readonly page?: number
        readonly perPage?: number
      } = {},
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      const page = params.page ?? 1
      const perPage = params.perPage ?? 20
      if (
        !Number.isSafeInteger(page) ||
        page < 1 ||
        !Number.isSafeInteger(perPage) ||
        perPage < 1 ||
        perPage > 50
      ) {
        throw new Error("Invalid pagination")
      }
      return transport.get<T>(BASE_PATH, {
        ...options,
        query: { ...params, page, perPage },
      })
    },
    getById<T = unknown>(
      id: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      return transport.get<T>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`,
        options
      )
    },
    create<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(BASE_PATH, { ...options, body: payload })
    },
    update<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.patch<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}`,
        { ...options, body: payload }
      )
    },
    /** The times of one of the professional's own schedules. */
    listSlots<T = unknown>(
      id: string,
      params: {
        workspaceId: string
        status?: string
        page?: number
        perPage?: number
      },
      options: Omit<TransportRequestOptions<T>, "query"> = {}
    ): Promise<T> {
      return transport.get<T>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/slots`,
        { ...options, query: params }
      )
    },
  }
}
