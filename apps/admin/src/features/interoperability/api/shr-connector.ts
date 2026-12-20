import type {
  OffsetPage,
  ShrConnectorStatus,
  ShrSubmission,
} from "@swastholink/contracts"
import { adminRequests } from "@/lib/api/requests"

const ROOT = "/api/v1/interoperability/shr"

export function getShrStatus() {
  return adminRequests.get<ShrConnectorStatus>(`${ROOT}/status`)
}

export function listShrSubmissions() {
  return adminRequests.get<OffsetPage<ShrSubmission>>(`${ROOT}/submissions`, {
    query: { perPage: 20 },
  })
}

export function retryShrSubmission(id: string) {
  return adminRequests.request<ShrSubmission>(
    "POST",
    `${ROOT}/submissions/${encodeURIComponent(id)}/retry`,
    { body: {} }
  )
}
