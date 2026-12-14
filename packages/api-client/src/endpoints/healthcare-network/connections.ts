import { assertIdentifier } from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

// Contract-aligned client; the backend must enforce scope, consent and transitions.
// Response DTOs remain subject to backend implementation and validation.
const BASE_PATH = "/api/v1/patient-connections"

export function createNetworkConnectionsEndpoints(transport: Transport) {
  return {
    list<T = unknown>(
      params: { readonly page?: number; readonly perPage?: number } = {},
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
        query: { page, per_page: perPage },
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
    accept<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/accept`,
        { ...options, body: payload }
      )
    },
    disconnect<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/disconnect`,
        { ...options, body: payload }
      )
    },
    reject<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/reject`,
        { ...options, body: payload }
      )
    },
  }
}
