import type { Transport } from "../../transport/fetch"

const BASE_PATH = "/api/v1/shared-services/search"

type Filters = Record<string, string | undefined>

/**
 * Search. The server makes every access decision;
 * each change names the version the caller read.
 */
export function createSharedServicesSearchEndpoints(transport: Transport) {
  return {
    list: <T = unknown>(params: Filters = {}) =>
      transport.get<T>(BASE_PATH, { query: params }),
  }
}
