"use client"

import type { AccountIdentity } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { RecordPanel } from "@/components/shared"
import { useUserRoles } from "../hooks/use-user-roles"
import { canManageUser } from "../utils/can-manage-user"
import { confirmRoleChange } from "../utils/confirm-role-change"
import { RoleChangeForm } from "./role-change-form"

export function UserRoles({
  user,
  actorId,
}: {
  readonly user: AccountIdentity
  readonly actorId: string
}) {
  const { record, changeRole } = useUserRoles(user)

  return (
    <Card className="rounded-3xl">
      <CardHeader>
        <CardTitle>
          <h2>Roles</h2>
        </CardTitle>
      </CardHeader>
      <CardContent className="space-y-4">
        <RecordPanel record={record}>
          {({ data: roles }) => (
            <>
              {roles.length === 0 ? (
                <p className="text-sm text-muted-foreground">No roles.</p>
              ) : null}
              <ul className="divide-y">
                {roles.map((role) => (
                  <li
                    key={`${role.workspaceId ?? "platform"}:${role.roleCode}`}
                    className="py-3 text-sm"
                  >
                    <strong>{role.roleName}</strong>
                    <p className="text-muted-foreground">
                      {role.scope === "platform"
                        ? "Platform"
                        : `Workspace: ${role.workspaceName ?? role.workspaceId}`}
                    </p>
                  </li>
                ))}
              </ul>
              {canManageUser(user, actorId) ? (
                <RoleChangeForm
                  disabled={record.busy}
                  onSubmit={(change) => {
                    if (confirmRoleChange(user, change)) changeRole(change)
                  }}
                />
              ) : null}
            </>
          )}
        </RecordPanel>
      </CardContent>
    </Card>
  )
}
