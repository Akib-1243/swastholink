import { providerRequests } from "@/lib/api/provider-requests"
import type { AnalyticsPage, AnalyticsRow } from "../types/records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the analytics resources. */
export const analyticsApi = {
  list(resource: string, query: Query) {
    return providerRequests.get<AnalyticsPage | readonly AnalyticsRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return providerRequests.get<AnalyticsRow>(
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
