import { adminRequests } from "@/lib/api/requests"
import type {
  ProfessionalVerificationPage,
  ProfessionalVerificationRow,
} from "../types/professional-verification-records"

type Query = Record<string, string | number | undefined>
type Method = "POST" | "PATCH" | "DELETE"

const ROOT = "/api/v1"

/** HTTP calls for the professional verification resources. */
export const professionalVerificationApi = {
  list(resource: string, query: Query) {
    return adminRequests.get<
      ProfessionalVerificationPage | readonly ProfessionalVerificationRow[]
    >(`${ROOT}/${resource}`, { query })
  },
  get(resource: string, id: string, query: Query) {
    return adminRequests.get<ProfessionalVerificationRow>(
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
