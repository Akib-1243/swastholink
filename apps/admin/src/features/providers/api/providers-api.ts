import { adminRequests } from "@/lib/api/requests"
import type { ProvidersPage, ProvidersRow } from "../types/providers-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the providers resources. */
export const providersApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<ProvidersPage | readonly ProvidersRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<ProvidersRow>(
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
