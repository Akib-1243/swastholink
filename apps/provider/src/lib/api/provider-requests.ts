import { apiClient } from "./client"

/** The transport calls provider features use: a GET with query, or a mutating request. */
export const providerRequests = {
  get: apiClient.transport.get,
  request: apiClient.transport.request,
}
