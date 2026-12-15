"use client"

import type { AccountIdentity } from "@swastholink/contracts"
import { DirectoryPanel } from "@/components/shared"
import { useDirectory } from "@/hooks/use-directory"
import { changeRole } from "../api/change-role"
import { getAccounts } from "../api/get-accounts"
import type { RoleChange } from "../types/user-management"
import { canManageUser } from "../utils/can-manage-user"
import { RoleChangeForm } from "./role-change-form"
import { UserRow } from "./user-row"

export function RoleManager({ actorId }: { readonly actorId: string }) {
  const directory = useDirectory(getAccounts)

  function applyChange(user: AccountIdentity, change: RoleChange) {
    if (
      !window.confirm(
        `Confirm ${change.operation} ${change.role} for ${user.email}?`
      )
    )
      return
    directory.update(() => changeRole(user, change), "Account updated.")
  }

  return (
    <DirectoryPanel
      directory={directory}
      renderRow={(user) => (
        <UserRow key={user.id} user={user}>
          {canManageUser(user, actorId) ? (
            <RoleChangeForm
              disabled={directory.busy}
              onSubmit={(change) => applyChange(user, change)}
            />
          ) : null}
        </UserRow>
      )}
    />
  )
}
