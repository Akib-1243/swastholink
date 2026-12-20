import { adminRequests } from "@/lib/api/requests"
import type {
  PlatformManagementPage,
  PlatformManagementRow,
} from "../types/platform-management-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the platform resources. */
export const platformManagementApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<
      PlatformManagementPage | readonly PlatformManagementRow[]
    >(`${ROOT}/${resource}`, { query })
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<PlatformManagementRow>(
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
