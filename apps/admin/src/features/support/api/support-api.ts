import { adminRequests } from "@/lib/api/requests"
import type { SupportPage, SupportRow } from "../types/support-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the support resources. */
export const supportApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<SupportPage | readonly SupportRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<SupportRow>(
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
