import { providerRequests } from "@/lib/api/provider-requests"
import type { ServiceOpsPage, ServiceOpsRow } from "../types/records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the service operations resources. */
export const serviceOperationsApi = {
  list(resource: string, query: Query) {
    return providerRequests.get<ServiceOpsPage | readonly ServiceOpsRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return providerRequests.get<ServiceOpsRow>(
      `${ROOT}/${resource}/${encodeURIComponent(id)}`,
      { query }
    )
  },
  create(resource: string, body: Record<string, unknown>) {
    return providerRequests.request("POST", `${ROOT}/${resource}`, { body })
  },
  act(
    resource: string,
    id: string,
    verb: string,
    method: Method,
    body: Record<string, unknown>
  ) {
    const suffix = verb ? `/${verb}` : ""
    return providerRequests.request(
      method,
      `${ROOT}/${resource}/${encodeURIComponent(id)}${suffix}`,
      { body }
    )
  },
}
