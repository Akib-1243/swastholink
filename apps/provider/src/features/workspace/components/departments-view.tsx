"use client"

import { ErrorState } from "@swastholink/ui/components/error-state"
import { Skeleton } from "@swastholink/ui/components/skeleton"
import { useWorkspaceOrganization } from "../hooks/use-workspace-organization"
import type { WorkspaceBoardConfig } from "../types/records"
import { WorkspaceBoard } from "./workspace-board"

const CONFIG: WorkspaceBoardConfig = {
  resource: "",
  title: "Departments",
  singular: "department",
  statusField: "status",
  statusOptions: ["active", "inactive", "archived"],
  detailBase: "/workspace/departments",
  fields: [
    { name: "name", label: "Department name", required: true },
    { name: "code", label: "Department code" },
  ],
}

/** Departments belong to the workspace's organization, so the list, create and detail are organization-scoped. */
export function WorkspaceDepartmentsView() {
  const organization = useWorkspaceOrganization()

  if (organization.isPending) {
    return <Skeleton className="h-44 w-full rounded-3xl" />
  }
  if (organization.isError) {
    return (
      <ErrorState
        title="Departments could not be loaded"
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
    <WorkspaceBoard
      config={{
        ...CONFIG,
        resource: `platform/organizations/${organization.data}/departments`,
      }}
    />
  )
}
