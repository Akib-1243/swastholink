import { clampPageSize } from "@swastholink/contracts"
import type { AccountAuditSummary, OffsetPage } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

export function createPlatformAuditEndpoints(transport: Transport) {
  return {
    list(page = 1, perPage = 20): Promise<OffsetPage<AccountAuditSummary>> {
      return transport.get<OffsetPage<AccountAuditSummary>>(
        "/api/v1/audit-events",
        { query: { page, perPage: clampPageSize(perPage) } }
      )
    },
  }
}
