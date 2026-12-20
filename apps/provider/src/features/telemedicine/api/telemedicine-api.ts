import { providerRequests } from "@/lib/api/provider-requests"
import type { TelemedicinePage, TelemedicineRow } from "../types/records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the telemedicine resources. */
export const telemedicineApi = {
  list(resource: string, query: Query) {
    return providerRequests.get<TelemedicinePage | readonly TelemedicineRow[]>(
      `${ROOT}/${resource}`,
      { query }
    )
  },
  get(resource: string, id: string, query: Query) {
    return providerRequests.get<TelemedicineRow>(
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
