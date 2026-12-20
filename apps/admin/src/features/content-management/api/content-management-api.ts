import { adminRequests } from "@/lib/api/requests"
import type {
  ContentManagementPage,
  ContentManagementRow,
} from "../types/content-management-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the content resources. */
export const contentManagementApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<
      ContentManagementPage | readonly ContentManagementRow[]
    >(`${ROOT}/${resource}`, { query })
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<ContentManagementRow>(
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
