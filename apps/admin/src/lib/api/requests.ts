import type {
  HttpMethod,
  TransportRequestOptions,
} from "@swastholink/api-client"
import { apiClient } from "./client"

/**
 * The transport calls admin features use: a GET with query, or a mutating
 * request. Both defer to the client at call time, so a test that swaps the
 * client keeps working.
 */
export const adminRequests = {
  get: <T>(path: string, options?: TransportRequestOptions<T>) =>
    apiClient.transport.get<T>(path, options),
  request: <T>(
    method: HttpMethod,
    path: string,
    options?: TransportRequestOptions<T>
  ) => apiClient.transport.request<T>(method, path, options),
}
