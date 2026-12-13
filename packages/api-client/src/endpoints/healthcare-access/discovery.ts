import {
  parseDiscoveryResponse,
  type DiscoveryQuery,
  type DiscoveryResponse,
} from "@swastholink/contracts"
import type { Transport, TransportRequestOptions } from "../../transport/fetch"

export function createHealthcareDiscoveryEndpoints(transport: Transport) {
  return {
    search(
      query: DiscoveryQuery = {},
      options: Omit<
        TransportRequestOptions<DiscoveryResponse>,
        "query" | "validate"
      > = {}
    ): Promise<DiscoveryResponse> {
      return transport.get<DiscoveryResponse>("/api/v1/demo/discovery", {
        ...options,
        query: {
          q: query.q,
          category: query.category,
        },
        validate: parseDiscoveryResponse,
      })
    },
  }
}
