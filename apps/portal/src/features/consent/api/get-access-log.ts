import { apiClient } from "@/lib/api/client"
import type { AccessLogResult, AccessLogRow } from "../types/access-log"
import { fieldOf } from "../utils/access-log"

interface AuditPage {
  readonly data?: readonly AccessLogRow[]
  readonly meta?: { readonly total?: number }
}

/** `ClinicalRecordAccessLog` writes this action on every read by somebody else. */
const ACCESS_ACTION = "clinical.record.access"
const ACCESS_LOG_PER_PAGE = 50

export async function getAccessLog(): Promise<AccessLogResult> {
  const page = await apiClient.transport.get<AuditPage>(
    "/api/v1/audit-events",
    {
      query: { page: 1, perPage: ACCESS_LOG_PER_PAGE },
    }
  )
  const rows = page.data ?? []
  // Filter here as well as server-side, so an unfiltered list never shows
  // unrelated events as if a clinician had opened a record.
  return {
    rows: rows.filter((row) => fieldOf(row, "action") === ACCESS_ACTION),
    total: page.meta?.total ?? rows.length,
  }
}
