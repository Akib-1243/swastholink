import type { AccountAuditSummary, OffsetPage } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

const PER_PAGE = 20

/** Recent security events caused by the signed-in account. */
export function getSecurityActivity(
  page: number
): Promise<OffsetPage<AccountAuditSummary>> {
  return apiClient.platform.auth.securityActivity(page, PER_PAGE)
}

/** Recent sign-in attempts on the signed-in account. */
export function getLoginHistory(
  page: number
): Promise<OffsetPage<AccountAuditSummary>> {
  return apiClient.platform.auth.loginHistory(page, PER_PAGE)
}
