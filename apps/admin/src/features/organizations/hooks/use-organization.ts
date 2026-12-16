import { useCallback } from "react"
import { useRecord } from "@/hooks/use-record"
import {
  changeOrganizationStatus,
  changeWorkspaceStatus,
} from "../api/change-status"
import { getOrganization } from "../api/get-organization"
import type { StatusAction } from "../types/organization-management"

/** One organization with its workspaces, and the status changes on them. */
export function useOrganization(id: string) {
  const load = useCallback(() => getOrganization(id), [id])
  const record = useRecord(load)

  return {
    record,
    changeStatus: (action: StatusAction) =>
      record.update(
        () => changeOrganizationStatus(id, action),
        "Organization updated."
      ),
    changeWorkspaceStatus: (workspaceId: string, action: StatusAction) =>
      record.update(
        () => changeWorkspaceStatus(workspaceId, action),
        "Workspace updated."
      ),
  }
}
