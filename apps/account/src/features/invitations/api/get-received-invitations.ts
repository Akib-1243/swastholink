import type { OffsetPage, WorkspaceInvitation } from "@swastholink/contracts"
import { apiClient } from "@/lib/api/client"

const PER_PAGE = 20

/** Invitations addressed to the signed-in account's own email address. */
export function getReceivedInvitations(
  page: number
): Promise<OffsetPage<WorkspaceInvitation>> {
  return apiClient.platform.memberships.listReceived(page, PER_PAGE)
}
