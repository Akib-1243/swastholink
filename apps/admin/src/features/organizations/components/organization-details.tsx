"use client"

import { useCallback } from "react"
import { RecordPanel } from "@/components/shared"
import { useRecord } from "@/hooks/use-record"
import {
  changeOrganizationStatus,
  changeWorkspaceStatus,
} from "../api/change-status"
import { getOrganization } from "../api/get-organization"
import { OrganizationSummaryCard } from "./organization-summary-card"
import { OrganizationWorkspacesCard } from "./organization-workspaces-card"

export function OrganizationDetails({
  organizationId,
}: {
  readonly organizationId: string
}) {
  const load = useCallback(
    () => getOrganization(organizationId),
    [organizationId]
  )
  const record = useRecord(load)

  return (
    <RecordPanel record={record}>
      {(organization) => (
        <>
          <OrganizationSummaryCard
            organization={organization}
            disabled={record.busy}
            onStatusChange={(action) =>
              record.update(
                () => changeOrganizationStatus(organization.id, action),
                "Organization updated."
              )
            }
          />
          <OrganizationWorkspacesCard
            organization={organization}
            disabled={record.busy}
            onStatusChange={(workspaceId, action) =>
              record.update(
                () => changeWorkspaceStatus(workspaceId, action),
                "Workspace updated."
              )
            }
          />
        </>
      )}
    </RecordPanel>
  )
}
