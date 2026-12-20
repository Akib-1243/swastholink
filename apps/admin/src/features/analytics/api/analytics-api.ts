import { adminRequests } from "@/lib/api/requests"
import type { AnalyticsPage, AnalyticsRow } from "../types/analytics-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the analytics resources. */
export const analyticsApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<AnalyticsPage | readonly AnalyticsRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<AnalyticsRow>(
      `${ROOT}/${resource}/${encodeURIComponent(id)}`,
      { query }
    )
  },
  act(
    resource: string,
    id: string,
    verb: string,
    method: Method,
    body?: Record<string, unknown>
  ) {
    return adminRequests.request(
      method,
      `${ROOT}/${resource}/${encodeURIComponent(id)}/${verb}`,
      { body: body ?? {} }
    )
  },
}
