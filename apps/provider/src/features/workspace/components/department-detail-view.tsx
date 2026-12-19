"use client"

import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useWorkspaceOrganization } from "../hooks/use-workspace-organization"
import type { WorkspaceAction } from "../types/records"
import { WorkspaceRecordPanel } from "./record-panel"

const ACTIONS: readonly WorkspaceAction[] = []

/** One department of the workspace's organization. */
export function WorkspaceDepartmentDetailView() {
  const organization = useWorkspaceOrganization()

  if (organization.isPending) {
    return <Skeleton className="h-44 w-full rounded-3xl" />
  }
  if (organization.isError) {
    return (
      <ErrorState
        title="Department could not be loaded"
        description={
          organization.error instanceof Error
            ? organization.error.message
            : "The request could not be completed."
        }
        onRetry={() => void organization.refetch()}
      />
    )
  }
  if (!organization.data) {
    return (
      <ErrorState
        title="No organization is linked to this workspace"
        description="Departments are kept by the organization that owns the workspace."
      />
    )
  }
  return (
    <WorkspaceRecordPanel
      resource={`platform/organizations/${organization.data}/departments`}
      singular="department"
      statusField="status"
      titleField=""
      detailBase="/workspace/departments"
      actions={ACTIONS}
    />
  )
}
