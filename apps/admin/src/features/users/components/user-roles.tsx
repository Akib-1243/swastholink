"use client"

import type { AccountIdentity } from "@swastholink/contracts"
import {
  Card,
  CardContent,
  CardHeader,
  CardTitle,
} from "@swastholink/ui/components/card"
import { useCallback } from "react"
import { RecordPanel } from "@/components/shared"
import { useRecord } from "@/hooks/use-record"
import { changeRole } from "../api/change-role"
import { getUserRoles } from "../api/get-user-roles"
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
  const load = useCallback(() => getUserRoles(user.id), [user.id])
  const record = useRecord(load)

  return (
    <Card>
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
                    if (confirmRoleChange(user, change))
                      record.update(
                        () => changeRole(user, change),
                        "Roles updated."
                      )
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
