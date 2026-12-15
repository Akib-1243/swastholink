"use client"

import type { AccountIdentity } from "@swastholink/contracts"
import { Button } from "@swastholink/ui/components/button"
import { DirectoryPanel } from "@/components/shared"
import { useDirectory } from "@/hooks/use-directory"
import { changeAccountStatus } from "../api/change-account-status"
import { getAccounts } from "../api/get-accounts"
import { canManageUser } from "../utils/can-manage-user"
import { UserRow } from "./user-row"

export function UserDirectory({ actorId }: { readonly actorId: string }) {
  const directory = useDirectory(getAccounts)

  function changeStatus(user: AccountIdentity) {
    const action = user.status === "active" ? "suspend" : "restore"
    if (!window.confirm(`Confirm ${action} for ${user.email}?`)) return
    directory.update(
      () => changeAccountStatus(user, action),
      "Account updated."
    )
  }

  return (
    <DirectoryPanel
      directory={directory}
      renderRow={(user) => (
        <UserRow key={user.id} user={user}>
          {canManageUser(user, actorId) ? (
            <Button
              variant="outline"
              disabled={directory.busy}
              onClick={() => changeStatus(user)}
            >
              {user.status === "active"
                ? "Suspend for review"
                : "Restore account"}
            </Button>
          ) : null}
        </UserRow>
      )}
    />
  )
}
