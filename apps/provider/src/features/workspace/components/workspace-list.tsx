import type { WorkspaceMembership } from "@swastholink/contracts"
import { WorkspaceCard } from "./workspace-card"

/** Workspaces the signed-in account can read; opening one is checked again on its own page. */
export function WorkspaceList({
  memberships,
}: {
  readonly memberships: readonly WorkspaceMembership[]
}) {
  const choices = memberships.filter(
    (m) => m.status === "active" && m.capabilities.includes("workspace.read")
  )

  return (
    <>
      {choices.length === 0 && (
        <p className="text-sm text-muted-foreground">
          Your account has no eligible workspaces.
        </p>
      )}
      <ul className="grid gap-3">
        {choices.map((membership) => (
          <li key={membership.workspace.workspaceId}>
            <WorkspaceCard membership={membership} />
          </li>
        ))}
      </ul>
    </>
  )
}
