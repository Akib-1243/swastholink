import { providerRequests } from "@/lib/api/provider-requests"
import type { IntegrationPage, IntegrationRow } from "../types/records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the integrations resources. */
export const interoperabilityApi = {
  list(resource: string, query: Query) {
    return providerRequests.get<IntegrationPage | readonly IntegrationRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return providerRequests.get<IntegrationRow>(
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
