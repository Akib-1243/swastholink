import { assertIdentifier } from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

export function createPersonalHealthProfileEndpoints(transport: Transport) {
  return {
    getById<T = unknown>(
      patientId: string,
      options: TransportRequestOptions<T> = {}
    ): Promise<T> {
      return transport.get<T>(
        `/api/v1/patients/${encodeURIComponent(assertIdentifier(patientId))}/health-profile`,
        options
      )
    },
  }
}
