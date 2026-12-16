import { apiClient } from "@/lib/api/client"

export const providerRequests = {
  get: apiClient.transport.get,
  request: apiClient.transport.request,
}
