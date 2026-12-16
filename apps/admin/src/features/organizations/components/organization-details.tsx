"use client"

import { RecordPanel } from "@/components/shared"
import { useOrganization } from "../hooks/use-organization"
import { OrganizationSummaryCard } from "./organization-summary-card"
import { OrganizationWorkspacesCard } from "./organization-workspaces-card"

export function OrganizationDetails({
  organizationId,
}: {
  readonly organizationId: string
}) {
  const { record, changeStatus, changeWorkspaceStatus } =
    useOrganization(organizationId)

  return (
    <RecordPanel record={record}>
      {(organization) => (
        <>
          <OrganizationSummaryCard
            organization={organization}
            disabled={record.busy}
            onStatusChange={changeStatus}
          />
          <OrganizationWorkspacesCard
            organization={organization}
            disabled={record.busy}
            onStatusChange={changeWorkspaceStatus}
          />
        </>
      )}
    </RecordPanel>
  )
}
