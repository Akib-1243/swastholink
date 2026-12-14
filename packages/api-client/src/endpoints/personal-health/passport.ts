import { assertIdentifier } from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

export function createPersonalHealthPassportEndpoints(transport: Transport) {
  return {
    getById<T = unknown>(
      patientId: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      return transport.get<T>(
        `/api/v1/patients/${encodeURIComponent(assertIdentifier(patientId))}/health-passport`,
        options
      )
    },
    generate<TResponse = unknown, TInput = Readonly<Record<string, unknown>>>(
      patientId: string,
      payload: TInput,
      options: Omit<TransportRequestOptions<TResponse>, "body"> = {}
    ): Promise<TResponse> {
      return transport.post<TResponse>(
        `/api/v1/patients/${encodeURIComponent(assertIdentifier(patientId))}/health-passport/generate`,
        { ...options, body: payload }
      )
    },
  }
}
