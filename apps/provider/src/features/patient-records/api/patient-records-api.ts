import { providerRequests } from "@/lib/api/provider-requests"
import type { PatientRecordsPage, PatientRecordsRow } from "../types/records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the patient file resources. */
export const patientRecordsApi = {
  list(resource: string, query: Query) {
    return providerRequests.get<
      PatientRecordsPage | readonly PatientRecordsRow[]
    >(`${ROOT}/${resource}`, { query })
  },
  get(resource: string, id: string, query: Query) {
    return providerRequests.get<PatientRecordsRow>(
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
