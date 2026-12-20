import { adminRequests } from "@/lib/api/requests"
import type { OperationsPage, OperationsRow } from "../types/operations-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the operations resources. */
export const operationsApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<OperationsPage | readonly OperationsRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<OperationsRow>(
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
