import { clampPageSize } from "@swastholink/contracts"
import type { AccountAuditSummary, OffsetPage } from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

export function createPlatformAuditEndpoints(transport: Transport) {
  return {
    getById(id: string, workspaceId?: string) {
      return transport.get<AccountAuditSummary>(
        "/api/v1/audit-events/" + encodeURIComponent(id),
        { query: { workspaceId } }
      )
    },
    list(
      page = 1,
      perPage = 20,
      workspaceId?: string
    ): Promise<OffsetPage<AccountAuditSummary>> {
      return transport.get<OffsetPage<AccountAuditSummary>>(
        "/api/v1/audit-events",
        {
          query: {
            page,
            perPage: Math.min(50, clampPageSize(perPage)),
            workspaceId,
          },
        }
      )
    },
  }
}
