import { assertIdentifier } from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

// Contract-aligned client; the backend must enforce scope, consent and transitions.
// Response DTOs remain subject to backend implementation and validation.
const BASE_PATH = "/api/v1/appointments"

export function createCareAppointmentsEndpoints(transport: Transport) {
  return {
    list<T = unknown>(
      params: {
        readonly workspaceId?: string
        readonly patientId?: string
        readonly day?: string
        readonly status?: string
        readonly upcoming?: boolean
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
    cancel<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/cancel`,
        { ...options, body: payload }
      )
    },
    confirm<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/confirm`,
        { ...options, body: payload }
      )
    },
    reschedule<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/reschedule`,
        { ...options, body: payload }
      )
    },
    /** The provider turns a request down; the time is freed. */
    decline<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/decline`,
        { ...options, body: payload }
      )
    },
    /** The patient has arrived, on the day of the visit. */
    checkIn<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/check-in`,
        { ...options, body: payload }
      )
    },
    /** The visit took place. Only once it has started. */
    complete<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/complete`,
        { ...options, body: payload }
      )
    },
    /** The patient did not come. Only once it has started. */
    noShow<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      id: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `${BASE_PATH}/${encodeURIComponent(assertIdentifier(id))}/no-show`,
        { ...options, body: payload }
      )
    },
  }
}
