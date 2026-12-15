import { clampPageSize } from "@swastholink/contracts"
import type {
  AccountAuditSummary,
  AuditExport,
  AuditLogEntry,
  OffsetPage,
} from "@swastholink/contracts"
import type { Transport } from "../../transport/fetch"

export function createPlatformAuditEndpoints(transport: Transport) {
  return {
    getById(id: string, workspaceId?: string) {
      return transport.get<AccountAuditSummary>(
        "/api/v1/audit-events/" + encodeURIComponent(id),
        { query: { workspaceId } }
      )
    },
    /** Platform auditors only, unless it is the signed-in person's own account. */
    forAccount(accountId: string, page = 1) {
      return transport.get<OffsetPage<AccountAuditSummary>>(
        "/api/v1/identity/accounts/" +
          encodeURIComponent(accountId) +
          "/security-activity",
        { query: { page } }
      )
    },
    history(
      targetType: string,
      targetId: string,
      workspaceId?: string,
      page = 1
    ) {
      return transport.get<OffsetPage<AuditLogEntry>>(
        "/api/v1/audit-events/history",
        {
          query: { targetType, targetId, workspaceId, page },
        }
      )
    },
    export(
      filters: {
        readonly workspaceId?: string
        readonly action?: string
        readonly outcome?: string
        readonly from?: string
        readonly to?: string
      } = {}
    ) {
      return transport.get<AuditExport>("/api/v1/audit-events/export", {
        query: filters,
      })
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
