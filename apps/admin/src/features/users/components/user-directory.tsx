"use client"

import { DirectoryPanel } from "@/components/shared"
import { useDirectory } from "@/hooks/use-directory"
import { changeAccountStatus } from "../api/change-account-status"
import { getAccounts } from "../api/get-accounts"
import { canManageUser } from "../utils/can-manage-user"
import { UserRow } from "./user-row"
import { UserStatusButton } from "./user-status-button"

export function UserDirectory({ actorId }: { readonly actorId: string }) {
  const directory = useDirectory(getAccounts)

  return (
    <DirectoryPanel
      directory={directory}
      renderRow={(user) => (
        <UserRow key={user.id} user={user}>
          {canManageUser(user, actorId) ? (
            <UserStatusButton
              user={user}
              disabled={directory.busy}
              onConfirm={(action) =>
                directory.update(
                  () => changeAccountStatus(user, action),
                  "Account updated."
                )
              }
            />
          ) : null}
        </UserRow>
      )}
    />
  )
}
