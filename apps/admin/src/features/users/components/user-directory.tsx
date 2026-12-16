"use client"

import { DirectoryPanel } from "@/components/shared"
import { useAccounts } from "../hooks/use-accounts"
import { canManageUser } from "../utils/can-manage-user"
import { UserRow } from "./user-row"
import { UserStatusButton } from "./user-status-button"

export function UserDirectory({ actorId }: { readonly actorId: string }) {
  const { directory, changeStatus } = useAccounts()

  return (
    <DirectoryPanel
      directory={directory}
      renderRow={(user) => (
        <UserRow key={user.id} user={user}>
          {canManageUser(user, actorId) ? (
            <UserStatusButton
              user={user}
              disabled={directory.busy}
              onConfirm={(action) => changeStatus(user, action)}
            />
          ) : null}
        </UserRow>
      )}
    />
  )
}
