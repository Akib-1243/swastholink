import { apiClient } from "@/lib/api/client"
import type { StatusAction } from "../types/organization-management"

const reasonFor = (action: StatusAction) =>
  action === "suspend" ? "security_review" : "resolved"

export function changeOrganizationStatus(id: string, action: StatusAction) {
  return apiClient.platform.governance.changeOrganization(
    id,
    action,
    reasonFor(action)
  )
}

export function changeWorkspaceStatus(id: string, action: StatusAction) {
  return apiClient.platform.governance.changeWorkspace(
    id,
    action,
    reasonFor(action)
  )
}
