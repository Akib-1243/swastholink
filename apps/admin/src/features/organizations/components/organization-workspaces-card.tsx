import type { OrganizationDirectoryDetails } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardDescription,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import type { StatusAction } from "../types/organization-management"
import { StatusChangeButton } from "./status-change-button"

export function OrganizationWorkspacesCard({
  organization,
  disabled,
  onStatusChange,
}: {
  readonly organization: OrganizationDirectoryDetails
  readonly disabled: boolean
  readonly onStatusChange: (workspaceId: string, action: StatusAction) => void
}) {
  // The API refuses workspace changes while the organization is suspended.
  const canChange = organization.status === "active"

  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>Workspaces</h2>
        </CardTitle>
        {canChange ? null : (
          <CardDescription>
            Restore the organization before changing its workspaces.
          </CardDescription>
        )}
      </CardHeader>
      <CardContent>
        {organization.workspaces.length === 0 ? (
          <p className="text-sm text-muted-foreground">No workspaces.</p>
        ) : null}
        <ul className="divide-y">
          {organization.workspaces.map((workspace) => (
            <li
              key={workspace.id}
              className="flex flex-wrap items-center justify-between gap-3 py-4 text-sm"
            >
              <div>
                <strong>{workspace.name}</strong> · {workspace.status}
              </div>
              {canChange ? (
                <StatusChangeButton
                  name={workspace.name}
                  status={workspace.status}
                  subject="workspace"
                  disabled={disabled}
                  onConfirm={(action) => onStatusChange(workspace.id, action)}
                />
              ) : null}
            </li>
          ))}
        </ul>
      </CardContent>
    </Card>
  )
}
